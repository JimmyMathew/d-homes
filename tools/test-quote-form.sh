#!/usr/bin/env bash
# Quote form test script (Git Bash). Needs the site running and the mail driver set to "log".
#   bash tools/test-quote-form.sh http://localhost:8080
# Prints PASS/FAIL per case; exits 1 if any case fails. Deletes data/ at the end (runtime only, gitignored).

BASE="${1:-http://localhost:8080}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/data/outbox"
RL="$ROOT/data/ratelimit"
TMP="$(mktemp -d)"
JAR="$TMP/jar.txt"
PASS=0; FAIL=0

check() { # name, condition result (0 = pass), detail
  if [ "$2" -eq 0 ]; then echo "PASS  $1"; PASS=$((PASS+1)); else echo "FAIL  $1  ($3)"; FAIL=$((FAIL+1)); fi
}
outbox_count() { ls "$OUT"/*.eml 2>/dev/null | wc -l | tr -d ' '; }
reset_rl() { rm -f "$RL"/*.json 2>/dev/null; }
new_session() {
  rm -f "$JAR"
  local html; html="$(curl -s -c "$JAR" -b "$JAR" "$BASE/contact.php")"
  CSRF="$(echo "$html" | sed -n 's/.*name="csrf" value="\([^"]*\)".*/\1/p' | head -1)"
  TS="$(echo "$html" | sed -n 's/.*name="ts" value="\([^"]*\)".*/\1/p' | head -1)"
}
# post_form <json|html> [extra curl args...] : valid fields by default; override by passing -F again (last wins is not guaranteed, so use post_raw for special cases)
post() { # mode, then curl -F args
  local mode="$1"; shift
  local accept=(); [ "$mode" = "json" ] && accept=(-H "Accept: application/json")
  curl -s -o "$TMP/body.txt" -D "$TMP/head.txt" -w "%{http_code}" -c "$JAR" -b "$JAR" "${accept[@]}" "$@" "$BASE/forms/quote.php"
}
VALID=(-F "name=Jane Smith" -F "email=jane@example.org" -F "phone=07700 900123" -F "location=LS1 4AP" -F "service=media-wall" -F "property_type=Residential" -F "message=I would like a quote for an oak slatted media wall in my living room." -F "consent=yes")

# test files
PYTMP="$(cygpath -m "$TMP" 2>/dev/null || echo "$TMP")"
python -I -c "from PIL import Image; Image.new('RGB',(40,40),(200,150,90)).save('$PYTMP/ok.jpg')"
echo "this is not an image" > "$TMP/fake.jpg"
head -c 6000000 /dev/urandom > "$TMP/big.jpg"
rm -rf "$ROOT/data"

# 1
code=$(curl -s -o /dev/null -w "%{http_code} %{redirect_url}" "$BASE/forms/quote.php")
echo "$code" | grep -q "^303 .*contact.php"; check "1  GET quote.php -> 303 to contact.php" $? "$code"

# 2 bad csrf
new_session; reset_rl
code=$(post json "${VALID[@]}" -F "csrf=wrong" -F "ts=$TS" -F "website=")
grep -q '"ok":false' "$TMP/body.txt" && [ "$code" = "403" ]; check "2  bad csrf -> 403 ok:false" $? "$code"

# tokens reused for cases 3-11, 13
new_session; sleep 5
T=(-F "csrf=$CSRF" -F "ts=$TS" -F "website=")

# 3 empty
reset_rl; code=$(post json "${T[@]}")
ok=0; for f in name email location service property_type message consent; do grep -q "\"$f\":" "$TMP/body.txt" || ok=1; done
[ "$code" = "422" ] && [ $ok -eq 0 ]; check "3  empty submit -> 422 with all required errors" $? "$code $(cat "$TMP/body.txt" | head -c 200)"

# 4 invalid email only
reset_rl; code=$(post json "${T[@]}" -F "name=Jane Smith" -F "email=not-an-email" -F "phone=" -F "location=LS1 4AP" -F "service=media-wall" -F "property_type=Residential" -F "message=I would like a quote for a media wall please." -F "consent=yes")
[ "$code" = "422" ] && grep -q '"email":' "$TMP/body.txt" && ! grep -q '"name":' "$TMP/body.txt" && ! grep -q '"location":' "$TMP/body.txt"; check "4  invalid email -> 422, only errors.email" $? "$code $(head -c 200 "$TMP/body.txt")"

# 5 honeypot
reset_rl; before=$(outbox_count)
code=$(post json "${VALID[@]}" -F "csrf=$CSRF" -F "ts=$TS" -F "website=http://spam")
[ "$code" = "200" ] && grep -q '"ok":true' "$TMP/body.txt" && [ "$(outbox_count)" = "$before" ]; check "5  honeypot -> fake success, nothing sent" $? "$code"

# 6 too fast (fresh tokens, post immediately)
new_session; reset_rl; before=$(outbox_count)
code=$(post json "${VALID[@]}" -F "csrf=$CSRF" -F "ts=$TS" -F "website=")
[ "$code" = "200" ] && grep -q '"ok":true' "$TMP/body.txt" && [ "$(outbox_count)" = "$before" ]; check "6  submitted too fast -> fake success, nothing sent" $? "$code"
sleep 5; T=(-F "csrf=$CSRF" -F "ts=$TS" -F "website=")

# 7 valid
reset_rl; before=$(outbox_count)
code=$(post json "${VALID[@]}" "${T[@]}")
newest=$(ls -t "$OUT"/*.eml 2>/dev/null | head -1)
[ "$code" = "200" ] && grep -q '"ok":true' "$TMP/body.txt" && [ "$(outbox_count)" = "$((before+1))" ] && grep -q "Name:" "$newest" && grep -qi "^Reply-To:" "$newest"; check "7  valid submit -> 200, .eml with Name: and Reply-To:" $? "$code"

# 8 valid + jpg
reset_rl; code=$(post json "${VALID[@]}" "${T[@]}" -F "photos[]=@$PYTMP/ok.jpg;type=image/jpeg")
newest=$(ls -t "$OUT"/*.eml 2>/dev/null | head -1)
[ "$code" = "200" ] && grep -q "attachment-1.jpg" "$newest"; check "8  valid + JPG -> attachment-1.jpg in .eml" $? "$code"

# 9 fake jpg
reset_rl; code=$(post json "${VALID[@]}" "${T[@]}" -F "photos[]=@$PYTMP/fake.jpg;type=image/jpeg")
[ "$code" = "422" ] && grep -q '"photos":' "$TMP/body.txt"; check "9  text file renamed .jpg -> 422 photos (type)" $? "$code $(head -c 160 "$TMP/body.txt")"

# 10 big file
reset_rl; code=$(post json "${VALID[@]}" "${T[@]}" -F "photos[]=@$PYTMP/big.jpg;type=image/jpeg")
[ "$code" = "422" ] && grep -q '"photos":' "$TMP/body.txt"; check "10 6 MB file -> 422 photos (size)" $? "$code $(head -c 160 "$TMP/body.txt")"

# 11 four files
reset_rl; code=$(post json "${VALID[@]}" "${T[@]}" -F "photos[]=@$PYTMP/ok.jpg" -F "photos[]=@$PYTMP/ok.jpg" -F "photos[]=@$PYTMP/ok.jpg" -F "photos[]=@$PYTMP/ok.jpg")
[ "$code" = "422" ] && grep -q '"photos":' "$TMP/body.txt"; check "11 four files -> 422 photos (count)" $? "$code $(head -c 160 "$TMP/body.txt")"

# 12 rate limit
reset_rl; last=""
for i in 1 2 3 4 5 6; do last=$(post json "${T[@]}"); done
[ "$last" = "429" ]; check "12 sixth POST in a row -> 429" $? "$last"

# 13 valid, no JSON
reset_rl; code=$(post html "${VALID[@]}" "${T[@]}")
grep -qi "^Location: ../contact.php?sent=1#quote-form" "$TMP/head.txt" && [ "$code" = "303" ]; check "13 valid without JSON -> 303 ?sent=1#quote-form" $? "$code $(grep -i '^Location' "$TMP/head.txt")"

# 14 invalid without JSON then GET
reset_rl; code=$(post html "${T[@]}" -F "name=Typed Name" -F "email=bad" -F "location=" -F "service=" -F "message=")
loc=$(grep -i '^Location' "$TMP/head.txt")
page=$(curl -s -b "$JAR" -c "$JAR" "$BASE/contact.php")
[ "$code" = "303" ] && echo "$loc" | grep -q "contact.php#quote-form" && echo "$page" | grep -q "is-invalid" && echo "$page" | grep -q 'value="Typed Name"'; check "14 invalid without JSON -> redirect, is-invalid + typed name kept" $? "$code $loc"

echo
echo "Passed: $PASS   Failed: $FAIL"
rm -rf "$ROOT/data" "$TMP"
[ "$FAIL" -eq 0 ]
