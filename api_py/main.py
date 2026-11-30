from fastapi import FastAPI, Query, HTTPException
from fastapi.middleware.cors import CORSMiddleware
import mysql.connector

app = FastAPI()

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

def db():
    try:
        return mysql.connector.connect(
            host="localhost",
            user="root",
            password="",  # если в PHP другой пароль — поставь его сюда
            database="videola"
        )
    except mysql.connector.Error as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.get("/api/v1/health")
def health():
    try:
        conn = db()
        conn.close()
        return {"ok": True, "db": "connected"}
    except Exception as e:
        return {"ok": False, "db": str(e)}

@app.get("/api/v1/search")
def search(q: str = Query(...)):
    conn = db()
    cur = conn.cursor(dictionary=True)
    cur.execute(
        "SELECT id, title, views FROM videos WHERE title LIKE %s LIMIT 20",
        (f"%{q}%",)
    )
    rows = cur.fetchall()
    cur.close()
    conn.close()
    return {"items": rows}

@app.get("/api/v1/recommend")
def recommend(video_id: int):
    conn = db()
    cur = conn.cursor(dictionary=True)
    cur.execute(
        "SELECT id, title, views FROM videos WHERE id != %s AND status = 'none' ORDER BY likes DESC LIMIT 6",
        (video_id,)
    )
    rows = cur.fetchall()
    cur.close()
    conn.close()
    return {"items": rows}
