import os
import shutil
import urllib.request

def setup_project():
    print("Setting up project directories...")
    # Create directories
    os.makedirs("assets", exist_ok=True)
    os.makedirs("css", exist_ok=True)
    
    # 1. Organize extracted images
    extracted_dir = "extracted_assets"
    if os.path.exists(extracted_dir):
        print("Organizing extracted assets...")
        
        # Logo - page 1 image 1
        logo_src = os.path.join(extracted_dir, "page_1_img_1_Image1.jpg")
        if os.path.exists(logo_src):
            shutil.copy(logo_src, os.path.join("assets", "logo.jpg"))
            print("  Copied logo.jpg")
            
        # Cover Photo - page 1 image 2
        cover_src = os.path.join(extracted_dir, "page_1_img_2_Image2.jpg")
        if os.path.exists(cover_src):
            shutil.copy(cover_src, os.path.join("assets", "cover.jpg"))
            print("  Copied cover.jpg")
            
        # Signature - page 2 image 2
        sig_src = os.path.join(extracted_dir, "page_2_img_2_Image2.jpg")
        if os.path.exists(sig_src):
            shutil.copy(sig_src, os.path.join("assets", "signature.jpg"))
            print("  Copied signature.jpg")
    else:
        print("Warning: extracted_assets directory not found.")

    # 2. Download FPDF library
    fpdf_url = "https://raw.githubusercontent.com/Setasign/FPDF/master/fpdf.php"
    fpdf_dest = "fpdf.php"
    if not os.path.exists(fpdf_dest):
        print("Downloading FPDF library...")
        try:
            urllib.request.urlretrieve(fpdf_url, fpdf_dest)
            print("  FPDF downloaded successfully.")
        except Exception as e:
            print(f"  Error downloading FPDF: {e}")
    else:
        print("  FPDF already exists.")

    # 3. Clean up temporary files
    print("Cleaning up temporary files...")
    if os.path.exists(extracted_dir):
        shutil.rmtree(extracted_dir)
        print("  Removed extracted_assets folder.")
    if os.path.exists("extract_assets.py"):
        os.remove("extract_assets.py")
        print("  Removed extract_assets.py script.")
        
    print("Project setup completed!")

if __name__ == "__main__":
    setup_project()
