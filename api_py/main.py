from fastapi import FastAPI, Query, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from datetime import datetime
import pymysql 

app = FastAPI()


app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

def db():
    try:
        return pymysql.connect(
            host="localhost",
            user="root",
            password="", 
            database="videola",
            cursorclass=pymysql.cursors.DictCursor
        )
    except pymysql.MySQLError as e:
        raise HTTPException(status_code=500, detail=f"Ошибка БД: {str(e)}")

class CommentCreate(BaseModel):
    video_id: int
    text: str
    user_id: int

class VoteCreate(BaseModel):
    video_id: int
    user_id: int
    type: str


@app.get("/api/v1/health")
def health():
    try:
        conn = db()
        conn.close()
        return {"ok": True, "db": "connected"}
    except Exception as e:
        return {"ok": False, "db": str(e)}

@app.get("/api/v1/videos")
def get_videos():
    conn = db()
    cur = conn.cursor()
    try:
        cur.execute("""
            SELECT v.id, v.title, v.filename, v.views, v.created_at, u.login AS author 
            FROM videos v
            JOIN users u ON u.id = v.user_id
            WHERE v.status = 'none'
            ORDER BY v.created_at DESC LIMIT 20
        """)
        return {"items": cur.fetchall()}
    finally:
        cur.close()
        conn.close()

@app.get("/api/v1/search")
def search(q: str = Query(...)):
    conn = db()
    cur = conn.cursor()
    try:
        cur.execute(
            "SELECT id, title, views, filename FROM videos WHERE title LIKE %s AND status = 'none' LIMIT 20",
            (f"%{q}%",)
        )
        return {"items": cur.fetchall()}
    finally:
        cur.close()
        conn.close()

@app.post("/api/v1/comments")
def add_comment(comment: CommentCreate):
    conn = db()
    cur = conn.cursor()
    try:
        cur.execute(
            "INSERT INTO comments (video_id, user_id, text) VALUES (%s, %s, %s)",
            (comment.video_id, comment.user_id, comment.text)
        )
        conn.commit()
        
        cur.execute("SELECT login FROM users WHERE id = %s", (comment.user_id,))
        user = cur.fetchone()
        
        return {
            "ok": True, 
            "comment": {
                "login": user['login'] if user else "User",
                "text": comment.text,
                "created_at": datetime.now().strftime("%d.%m.%Y %H:%M")
            }
        }
    except Exception as e:
        conn.rollback()
        raise HTTPException(status_code=500, detail=str(e))
    finally:
        cur.close()
        conn.close()

@app.post("/api/v1/like")
def vote(vote: VoteCreate):
    if vote.type not in ['like', 'dislike']:
        raise HTTPException(status_code=400, detail="Неверный тип голоса")

    conn = db()
    cur = conn.cursor()
    
    try:
        # Проверяем, голосовал ли уже
        cur.execute(
            "SELECT type FROM video_likes WHERE user_id = %s AND video_id = %s",
            (vote.user_id, vote.video_id)
        )
        existing = cur.fetchone()

        if existing:
            if existing['type'] == vote.type:
                cur.execute("DELETE FROM video_likes WHERE user_id = %s AND video_id = %s", (vote.user_id, vote.video_id))
                cur.execute(f"UPDATE videos SET {vote.type}s = {vote.type}s - 1 WHERE id = %s", (vote.video_id,))
            else:
                cur.execute("UPDATE video_likes SET type = %s WHERE user_id = %s AND video_id = %s", (vote.type, vote.user_id, vote.video_id))
                cur.execute(f"UPDATE videos SET {vote.type}s = {vote.type}s + 1 WHERE id = %s", (vote.video_id,))
                old_type = 'dislike' if vote.type == 'like' else 'like'
                cur.execute(f"UPDATE videos SET {old_type}s = {old_type}s - 1 WHERE id = %s", (vote.video_id,))
        else:
            cur.execute("INSERT INTO video_likes (user_id, video_id, type) VALUES (%s, %s, %s)", (vote.user_id, vote.video_id, vote.type))
            cur.execute(f"UPDATE videos SET {vote.type}s = {vote.type}s + 1 WHERE id = %s", (vote.video_id,))

        conn.commit()

        cur.execute("SELECT likes, dislikes FROM videos WHERE id = %s", (vote.video_id,))
        counts = cur.fetchone()

        return {"ok": True, "likes": counts['likes'], "dislikes": counts['dislikes']}
    
    except Exception as e:
        conn.rollback()
        raise HTTPException(status_code=500, detail=str(e))
    finally:
        cur.close()
        conn.close()

@app.get("/api/v1/recommend")
def recommend(video_id: int):
    conn = db()
    cur = conn.cursor()
    try:
        cur.execute(
            "SELECT id, title, views FROM videos WHERE id != %s AND status = 'none' ORDER BY likes DESC LIMIT 6",
            (video_id,)
        )
        return {"items": cur.fetchall()}
    finally:
        cur.close()
        conn.close()

        
@app.get("/api/v1/comments/{video_id}")
def get_comments(video_id: int):
    conn = db()
    cur = conn.cursor()
    try:
        cur.execute(
            "SELECT c.text, c.created_at, u.login FROM comments c JOIN users u ON u.id = c.user_id WHERE c.video_id = %s",
            (video_id,)
        )
        return {"items": cur.fetchall()}
    finally:
        cur.close()
        conn.close()