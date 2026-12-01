from PIL import Image
import glob

for path in glob.glob('assets/*.*'):
    try:
        im = Image.open(path)
        colors = im.getcolors(maxcolors=10000)
        # sample blue pixels
        pixels = list(im.getdata())
        blue_cnt = 0
        total = len(pixels)
        for p in pixels[::10]:
            if len(p) >= 3:
                r, g, b = p[0], p[1], p[2]
                if b > r + 30 and b > g + 20:
                    blue_cnt += 1
        print(f"{path}: {im.size} {im.mode}, sampled blue %: {round(blue_cnt / (total/10) * 100, 2)}%")
    except Exception as e:
        print(f"{path}: {e}")
