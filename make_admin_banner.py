import os
from PIL import Image, ImageEnhance

# Buat banner HD admin bernuansa malam/dark twilight mewah ferris wheel
img_path = os.path.join('public', 'images', 'hero_resort.jpg')
out_path = os.path.join('public', 'images', 'admin_banner_dark_hd.jpg')

if os.path.exists(img_path):
    with Image.open(img_path) as im:
        # Crop area bianglala yang megah & tajam
        w, h = im.size
        # Ambil proporsi 16:6 atau 16:5 yang pas untuk banner
        crop_box = (int(w * 0.15), int(h * 0.05), int(w * 0.95), int(h * 0.65))
        cropped = im.crop(crop_box)
        cropped = cropped.resize((1400, 480), Image.LANCZOS)
        
        # Pertajam detail gambar
        enhancer = ImageEnhance.Sharpness(cropped)
        sharpened = enhancer.enhance(1.4)
        
        # Kontras warna mewah
        c_enhancer = ImageEnhance.Contrast(sharpened)
        contrasted = c_enhancer.enhance(1.1)

        contrasted.save(out_path, quality=95)
        print("admin_banner_dark_hd.jpg generated successfully!")
else:
    print("hero_resort.jpg not found")
