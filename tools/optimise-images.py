#!/usr/bin/env python
"""
Image helper for the D-HOMES site (Pillow only).

Run it with isolated mode:  python -I tools/optimise-images.py ...

Usage
  Crop + resize + save (WebP, or JPEG when DEST ends in .jpg):
    optimise-images.py SRC DEST WIDTH HEIGHT [--quality 80] [--focus 0.5,0.5] [--before]
        [--overlay 0.4] [--wordmark "D-HOMES"]

  Project photo pair (full 1600x1200 + thumbnail 800x600 next to it):
    optimise-images.py SRC DEST_BASE.webp --thumb [--quality 80] [--focus x,y]
        -> DEST_BASE.webp and DEST_BASE-thumb.webp

  Neutral placeholder when no photo can be downloaded:
    optimise-images.py --generate "Label" DEST WIDTH HEIGHT

Options
  --focus x,y   crop around this point (0-1 each, default centre)
  --before      "before" look for the before/after demo: desaturate, darken, soften
  --overlay F   darken the image by fraction F (0-1), e.g. 0.4 for the OG image
  --wordmark T  draw text T centred (Georgia Bold) for the OG image

EXIF is always stripped. Never hotlink; download first, then process.
"""
import argparse
import os
import sys

from PIL import Image, ImageDraw, ImageEnhance, ImageFilter, ImageFont, ImageOps

GOLD = (205, 164, 94)       # #cda45e  template accent
DARK = (41, 38, 31)         # #29261f  template surface
GEORGIA_BOLD = r"C:\Windows\Fonts\georgiab.ttf"
GEORGIA = r"C:\Windows\Fonts\georgia.ttf"


def parse_focus(text):
    try:
        x, y = (float(v) for v in text.split(","))
    except ValueError:
        sys.exit("--focus must look like 0.5,0.5")
    if not (0 <= x <= 1 and 0 <= y <= 1):
        sys.exit("--focus values must be between 0 and 1")
    return x, y


def crop_to_ratio(img, width, height, focus):
    """Crop img to the width:height aspect ratio around the focus point."""
    target = width / height
    w, h = img.size
    if w / h > target:                      # too wide: trim left/right
        new_w = round(h * target)
        left = round((w - new_w) * focus[0])
        return img.crop((left, 0, left + new_w, h))
    new_h = round(w / target)               # too tall: trim top/bottom
    top = round((h - new_h) * focus[1])
    return img.crop((0, top, w, top + new_h))


def make_before(img):
    img = ImageEnhance.Color(img).enhance(0.15)        # desaturate 85%
    img = ImageEnhance.Brightness(img).enhance(0.8)
    return img.filter(ImageFilter.GaussianBlur(1.2))


def font(path, size):
    try:
        return ImageFont.truetype(path, size)
    except OSError:
        return ImageFont.load_default()


def save(img, dest, quality):
    os.makedirs(os.path.dirname(os.path.abspath(dest)), exist_ok=True)
    lower = dest.lower()
    if lower.endswith((".jpg", ".jpeg")):
        img.save(dest, "JPEG", quality=quality, optimize=True, progressive=True)
    elif lower.endswith(".png"):
        img.save(dest, "PNG", optimize=True)
    else:
        img.save(dest, "WEBP", quality=quality, method=6)
    print(f"{dest}  {img.size[0]}x{img.size[1]}  {os.path.getsize(dest) / 1024:.0f} KB")


def process(src, dest, width, height, quality, focus, before, overlay, wordmark):
    img = Image.open(src)
    img = ImageOps.exif_transpose(img).convert("RGB")   # honour rotation, then drop EXIF
    img = crop_to_ratio(img, width, height, focus)
    img = img.resize((width, height), Image.LANCZOS)
    if before:
        img = make_before(img)
    if overlay:
        img = Image.blend(img, Image.new("RGB", img.size, (0, 0, 0)), overlay)
    if wordmark:
        draw = ImageDraw.Draw(img)
        f = font(GEORGIA_BOLD, round(height * 0.16))
        box = draw.textbbox((0, 0), wordmark, font=f)
        draw.text(((width - (box[2] - box[0])) / 2 - box[0],
                   (height - (box[3] - box[1])) / 2 - box[1]),
                  wordmark, font=f, fill=(255, 255, 255))
    save(img, dest, quality)


def generate(label, dest, width, height):
    """Dark-to-gold gradient with the slot label: used only if no photo is available."""
    grad = Image.linear_gradient("L").resize((width, height))
    img = Image.composite(Image.new("RGB", (width, height), GOLD),
                          Image.new("RGB", (width, height), DARK), grad)
    draw = ImageDraw.Draw(img)
    text = f"Image TBC - {label} - {width}x{height}"
    f = font(GEORGIA, max(14, round(min(width, height) * 0.05)))
    box = draw.textbbox((0, 0), text, font=f)
    draw.text(((width - (box[2] - box[0])) / 2 - box[0], (height - (box[3] - box[1])) / 2 - box[1]),
              text, font=f, fill=(255, 255, 255))
    save(img, dest, 80)


def main():
    p = argparse.ArgumentParser(description="Crop, resize and compress images for the D-HOMES site.",
                                usage="optimise-images.py SRC DEST WIDTH HEIGHT [options]\n"
                                      "       optimise-images.py SRC DEST_BASE.webp --thumb [options]\n"
                                      "       optimise-images.py --generate LABEL DEST WIDTH HEIGHT")
    p.add_argument("--generate", metavar="LABEL", help="create a neutral placeholder instead of processing a photo")
    p.add_argument("--thumb", action="store_true", help="write DEST (1600x1200) and DEST-thumb (800x600)")
    p.add_argument("--quality", type=int, default=80)
    p.add_argument("--focus", default="0.5,0.5")
    p.add_argument("--before", action="store_true")
    p.add_argument("--overlay", type=float, default=0.0)
    p.add_argument("--wordmark", default="")
    p.add_argument("args", nargs="*", help="SRC DEST WIDTH HEIGHT (or DEST WIDTH HEIGHT with --generate)")
    a = p.parse_args()

    focus = parse_focus(a.focus)
    if a.generate:
        if len(a.args) != 3:
            p.error("--generate needs DEST WIDTH HEIGHT")
        generate(a.generate, a.args[0], int(a.args[1]), int(a.args[2]))
        return
    if a.thumb:
        if len(a.args) != 2:
            p.error("--thumb needs SRC DEST_BASE.webp")
        src, dest = a.args
        base, ext = os.path.splitext(dest)
        process(src, dest, 1600, 1200, a.quality, focus, a.before, a.overlay, a.wordmark)
        process(src, f"{base}-thumb{ext}", 800, 600, a.quality, focus, a.before, a.overlay, a.wordmark)
        return
    if len(a.args) != 4:
        p.error("expected SRC DEST WIDTH HEIGHT")
    src, dest, w, h = a.args
    process(src, dest, int(w), int(h), a.quality, focus, a.before, a.overlay, a.wordmark)


if __name__ == "__main__":
    main()
