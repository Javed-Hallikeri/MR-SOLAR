from PIL import Image

im1 = Image.open('assets/1.png')
print("1.png bbox:", im1.getbbox())

im_mr = Image.open('assets/mr.png')
print("mr.png bbox:", im_mr.getbbox())

# Let's save 1.png and mr.png trimmed transparent PNGs as assets/stamp.png
# Let's check which one is cleaner and save it as assets/stamp.png
bbox = im1.getbbox()
if bbox:
    cropped = im1.crop(bbox)
    cropped.save('assets/stamp.png')
    print("Saved assets/stamp.png from 1.png, size:", cropped.size)
