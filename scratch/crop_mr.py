from PIL import Image

im = Image.open('assets/mr.png')
# Check alpha channel of mr.png
if im.mode == 'RGBA':
    r, g, b, a = im.split()
    bbox = a.getbbox()
    print("mr.png alpha bbox:", bbox)
    if bbox:
        cropped = im.crop(bbox)
        cropped.save('assets/stamp_hd.png')
        print("Saved assets/stamp_hd.png, size:", cropped.size)
