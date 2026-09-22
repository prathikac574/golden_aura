from werkzeug.security import generate_password_hash, check_password_hash
import sqlite3
from datetime import date, datetime

class GoldenAuraDB:
    def __init__(self, db_path='golden_aura.db'):
        self.db_path = db_path
        self.init_db()

    def get_conn(self):
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        return conn

    def init_db(self):
        with self.get_conn() as db:
            cur = db.cursor()
            # Same schema as app.py
            cur.executescript(''' [schema from before] ''')
            db.commit()

    def book_room(self, user_id, room_id, name, email, check_in, check_out):
        # booking logic
        pass

# Use as library
db = GoldenAuraDB()

