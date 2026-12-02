"""Generate the placeholder PNG icons (favicon-32.png, apple-touch-icon.png). Run: python -I tools/make-brand-icons.py"""
import os
from PIL import Image, ImageDraw, ImageFont

DARK, GOLD = (12, 11, 9), (205, 164, 94)      # #0c0b09, #cda45e
FONT = r"C:\Windows\Fonts\georgiab.ttf"
out = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "assets", "img", "brand")


def icon(size, name):
    img = Image.new("RGB", (size, size), DARK)
    d = ImageDraw.Draw(img)
    pad = max(1, round(size * 0.04))
    d.rectangle([pad, pad, size - 1 - pad, size - 1 - pad], outline=GOLD, width=max(1, round(size * 0.04)))
    f = ImageFont.truetype(FONT, round(size * 0.66))
    box = d.textbbox((0, 0), "D", font=f)
    d.text(((size - (box[2] - box[0])) / 2 - box[0], (size - (box[3] - box[1])) / 2 - box[1]), "D", font=f, fill=GOLD)
    img.save(os.path.join(out, name), "PNG", optimize=True)
    print(name, size)


icon(32, "favicon-32.png")
icon(180, "apple-touch-icon.png")
