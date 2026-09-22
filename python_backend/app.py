from flask import Flask, render_template_string, request, session, redirect, flash, url_for
import sqlite3
from datetime import datetime, date
from werkzeug.security import generate_password_hash, check_password_hash
app = Flask(__name__)
app.secret_key = 'golden_aura_secret'

def get_db():
    conn = sqlite3.connect('golden_aura.db')
    conn.row_factory = sqlite3.Row
    return conn

def init_db():
    with get_db() as db:
        cur = db.cursor()
        cur.executescript('''
        DROP TABLE IF EXISTS bookings;
        DROP TABLE IF EXISTS rooms;
        DROP TABLE IF EXISTS users;
        CREATE TABLE rooms (
          id INTEGER PRIMARY KEY,
          name TEXT NOT NULL,
          type TEXT NOT NULL,
          description TEXT NOT NULL,
          price REAL NOT NULL,
          has_private_pool INTEGER NOT NULL DEFAULT 0
        );
        CREATE TABLE users (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          username TEXT UNIQUE NOT NULL,
          password_hash TEXT NOT NULL,
          full_name TEXT NOT NULL,
          email TEXT NOT NULL
        );
        CREATE TABLE bookings (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          booking_ref TEXT UNIQUE NOT NULL,
          user_id INTEGER,
          room_id INTEGER NOT NULL,
          room_number TEXT NOT NULL,
          full_name TEXT NOT NULL,
          email TEXT NOT NULL,
          check_in DATE NOT NULL,
          check_out DATE NOT NULL,
          total_price REAL NOT NULL,
          status TEXT DEFAULT 'confirmed',
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        ''')
        # Rooms
        cur.executemany("INSERT OR IGNORE INTO rooms (id, name, type, description, price, has_private_pool) VALUES (?, ?, ?, ?, ?, ?)", [
            (1, 'Standard Room', 'Standard', 'Comfortable garden-facing retreat', 4500, 0),
            (2, 'Deluxe Room', 'Deluxe', 'Generous space and lake proximity', 7200, 0),
            (3, 'Premium Lake Room', 'Premium Lake View', 'Direct lake views', 9800, 0),
            (4, 'Elite Pool Suite', 'Elite Suite', 'Private plunge pool and terrace', 18500, 1)
        ])
        # Demo users
        guest_hash = generate_password_hash('guest123')
        elite_hash = generate_password_hash('elite123')
        user_hash = generate_password_hash('user1234')
        cur.executemany("INSERT OR IGNORE INTO users (username, password_hash, full_name, email) VALUES (?, ?, ?, ?)", [
            ('guestdemo', guest_hash, 'Demo Guest', 'guest@goldenaura.com'),
            ('eliteguest', elite_hash, 'Elite Guest', 'elite@goldenaura.com'),
            ('user1234', user_hash, 'User Demo', 'user1234@goldenaura.com')
        ])
        db.commit()

init_db()

def get_user_id():
    return session.get('user_id')

def login(username, password):
    with get_db() as db:
        user = db.execute("SELECT * FROM users WHERE username = ?", (username,)).fetchone()
        if user and check_password_hash(user['password_hash'], password):
            session['user_id'] = user['id']
            session['username'] = user['username']
            session['full_name'] = user['full_name']
            session['email'] = user['email']
            return True
    return False

def require_login():
    if not get_user_id():
        flash('Login required')
        return redirect('/login')

@app.route('/')
def index():
    return '''
    <!doctype html>
    <html>
    <head><title>Golden Aura</title></head>
    <body>
    <h1>Golden Aura Lakeside Retreat</h1>
    <a href="/rooms">View Rooms</a> | <a href="/login">Login</a> | <a href="/user_portal">Portal</a>
    </body>
    </html>
    '''

@app.route('/rooms')
def rooms():
    if not get_user_id():
        return redirect('/login')
    with get_db() as db:
        rooms = db.execute("SELECT * FROM rooms ORDER BY price").fetchall()
    table = ''.join(f'<tr><td>{r["name"]}</td><td>{r["type"]}</td><td>INR {r["price"]}</td><td><a href="/bookings?room_id={r["id"]}">Book</a></td></tr>' for r in rooms)
    return f'''
    <h1>Rooms</h1>
    <table border="1">{table}</table>
    <a href="/">Home</a>
    '''

@app.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        if login(request.form['username'], request.form['password']):
            return redirect('/user_portal')
        flash('Invalid credentials')
    return '''
    <h1>Login</h1>
    <form method="post">
    Username: <input name="username" value="user1234"><br>
    Password: <input type="password" name="password" value="user1234"><br>
    <button>Login</button>
    </form>
    <p>Demo: user1234 / user1234</p>
    '''

@app.route('/user_portal')
def user_portal():
    if not get_user_id():
        return redirect('/login')
    user_id = get_user_id()
    with get_db() as db:
        bookings = db.execute("SELECT b.*, r.name FROM bookings b JOIN rooms r ON b.room_id = r.id WHERE b.user_id = ? ORDER BY b.created_at DESC", (user_id,)).fetchall()
    table = ''.join(f'<tr><td>{b["booking_ref"]}</td><td>{b["room_number"]}</td><td>{b["name"]}</td><td>{b["check_in"]}</td><td>{b["check_out"]}</td></tr>' for b in bookings)
    return f'''
    <h1>User Portal - {session["full_name"]}</h1>
    <h2>My Bookings</h2>
    <table border="1">{table or '<tr><td colspan=5>No bookings</td></tr>'}</table>
    <a href="/rooms">Rooms</a> | <a href="/logout">Logout</a>
    '''

@app.route('/bookings', methods=['GET', 'POST'])
def bookings():
    if not get_user_id():
        return redirect('/login')
    room_id = int(request.args.get('room_id', 0))
    with get_db() as db:
        room = db.execute("SELECT * FROM rooms WHERE id = ?", (room_id,)).fetchone()
        if not room:
            return 'Room not found', 404
        if request.method == 'POST':
            ref = f'GA-{date.today().isoformat()}-{int(datetime.now().timestamp()) % 10000}'
            room_no = f'{room["type"][0].upper()}201'  # Simple room no
            db.execute('''
            INSERT INTO bookings (booking_ref, user_id, room_id, room_number, full_name, email, check_in, check_out, total_price) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ''', (ref, get_user_id(), room_id, room_no, request.form['name'], request.form['email'], request.form['checkin'], request.form['checkout'], room['price']))
            db.commit()
            return f'<h1>Booking Confirmed!</h1><p>Room {room_no}</p><a href="/user_portal">Portal</a>'
    return f'''
    <h1>Book {room["name"]}</h1>
    <form method="post">
    Name: <input name="name" required><br>
    Email: <input name="email" required><br>
    Checkin: <input name="checkin" type="date" required><br>
    Checkout: <input name="checkout" type="date" required><br>
    <button>Book</button>
    </form>
    <a href="/rooms">Back</a>
    '''

@app.route('/logout')
def logout():
    session.clear()
    return redirect('/')

if __name__ == '__main__':
    app.run(debug=True, port=5000, host='0.0.0.0')
