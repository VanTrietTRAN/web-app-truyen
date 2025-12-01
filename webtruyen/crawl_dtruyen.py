import requests
from bs4 import BeautifulSoup
import mysql.connector

# Kết nối đến cơ sở dữ liệu MySQL
db = mysql.connector.connect(
    host="127.0.0.1",  # Thay đổi thông tin kết nối nếu cần
    user="root",
    password="29092002",
    database="truyentest",  # Thay bằng tên CSDL của bạn
    port=3306
)
cursor = db.cursor()

# Hàm lưu dữ liệu vào bảng stories
def save_story(story_data):
    query = """
        INSERT INTO stories (id, name, descriptions, image, slug, author_id, created_at, updated_at)
        VALUES (%s, %s, %s, %s, %s, %s, NOW(), NOW())
        ON DUPLICATE KEY UPDATE
        name=VALUES(name), descriptions=VALUES(descriptions), image=VALUES(image), slug=VALUES(slug), author_id=VALUES(author_id), updated_at=NOW()
    """
    cursor.execute(query, story_data)
    db.commit()

# Hàm lưu dữ liệu vào bảng chapters
def save_chapter(chapter_data):
    query = """
        INSERT INTO chapters (id, number, name, content, story_id, created_at, updated_at)
        VALUES (%s, %s, %s, %s, %s, NOW(), NOW())
        ON DUPLICATE KEY UPDATE
        name=VALUES(name), content=VALUES(content), updated_at=NOW()
    """
    cursor.execute(query, chapter_data)
    db.commit()

# Hàm crawl chương từ trang chi tiết của truyện
def crawl_chapters(story_slug, story_id):
    base_chapter_url = f"https://dtruyen.net/{story_slug}/"
    response = requests.get(base_chapter_url)
    if response.status_code != 200:
        print(f"Không thể kết nối: {base_chapter_url}")
        return

    soup = BeautifulSoup(response.text, 'html.parser')
    chapter_list = soup.find_all('a', class_='chapter')[:10]  # Lấy 10 chương đầu
    for idx, chapter in enumerate(chapter_list, start=1):
        chapter_name = chapter.text.strip()
        chapter_url = chapter['href']
        chapter_content = get_chapter_content(chapter_url)

        chapter_data = (None, idx, chapter_name, chapter_content, story_id)
        save_chapter(chapter_data)
        print(f"  Lưu chương {idx}: {chapter_name}")

# Hàm lấy nội dung chương
def get_chapter_content(chapter_url):
    response = requests.get(chapter_url)
    if response.status_code != 200:
        print(f"Không thể kết nối: {chapter_url}")
        return ""

    soup = BeautifulSoup(response.text, 'html.parser')
    content_div = soup.find('div', class_='chapter-content')  # Cập nhật class nếu cần
    return content_div.get_text(strip=True) if content_div else ""

# Hàm crawl dữ liệu từ trang
def crawl_stories(url):
    response = requests.get(url)
    if response.status_code != 200:
        print(f"Không thể kết nối: {url}")
        return
    
    soup = BeautifulSoup(response.text, 'html.parser')
    
    # Tìm danh sách các truyện
    story_list = soup.find_all('div', class_='truyen-item')  # Cập nhật class nếu cần
    for story in story_list:
        name = story.find('h3').text.strip()
        slug = story.find('a')['href'].split('/')[-1]
        descriptions = story.find('p').text.strip() if story.find('p') else ""
        image = story.find('img')['src']
        author_name = story.find('span', class_='author').text.strip() if story.find('span', class_='author') else "Unknown"
        
        # Kiểm tra và thêm tác giả
        cursor.execute("SELECT id FROM authors WHERE name=%s", (author_name,))
        author = cursor.fetchone()
        if author:
            author_id = author[0]
        else:
            cursor.execute("INSERT INTO authors (name, created_at, updated_at) VALUES (%s, NOW(), NOW())", (author_name,))
            db.commit()
            author_id = cursor.lastrowid
        
        # Lưu thông tin truyện
        story_data = (None, name, descriptions, image, slug, author_id)
        save_story(story_data)

        # Lấy ID truyện sau khi lưu
        cursor.execute("SELECT id FROM stories WHERE slug=%s", (slug,))
        story_id = cursor.fetchone()[0]
        
        print(f"Lưu truyện: {name}")
        
        # Crawl 10 chương đầu
        crawl_chapters(slug, story_id)

# Bắt đầu crawl
if __name__ == "__main__":
    base_url = "https://dtruyen.net/truyen-duoc-xem-nhieu-nhat/"
    crawl_stories(base_url)
