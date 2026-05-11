const bcrypt = require('bcryptjs');
const db = require('../config/database');

const getAll = async (req, res) => {
    try {
        const [rows] = await db.query(
            'SELECT id, name, username, email, role, is_active, created_at FROM users ORDER BY created_at DESC'
        );
        res.json({ success: true, data: rows });
    } catch (err) {
        res.status(500).json({ success: false, message: err.message });
    }
};

const getById = async (req, res) => {
    try {
        const [rows] = await db.query(
            'SELECT id, name, username, email, role, is_active FROM users WHERE id = ?',
            [req.params.id]
        );
        if (!rows.length) return res.status(404).json({ success: false, message: 'User tidak ditemukan' });
        res.json({ success: true, data: rows[0] });
    } catch (err) {
        res.status(500).json({ success: false, message: err.message });
    }
};

const create = async (req, res) => {
    try {
        const { name, username, email, password, role } = req.body;
        const hashed = await bcrypt.hash(password, 12);
        const [result] = await db.query(
            'INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)',
            [name, username, email, hashed, role || 'staff']
        );
        res.status(201).json({ success: true, message: 'User berhasil dibuat', id: result.insertId });
    } catch (err) {
        if (err.code === 'ER_DUP_ENTRY') {
            return res.status(400).json({ success: false, message: 'Username atau email sudah digunakan' });
        }
        res.status(500).json({ success: false, message: err.message });
    }
};

const update = async (req, res) => {
    try {
        const { name, username, email, password, role, is_active } = req.body;
        let query = 'UPDATE users SET name=?, username=?, email=?, role=?, is_active=?';
        let params = [name, username, email, role, is_active];

        if (password) {
            const hashed = await bcrypt.hash(password, 12);
            query += ', password=?';
            params.push(hashed);
        }

        query += ' WHERE id=?';
        params.push(req.params.id);

        await db.query(query, params);
        res.json({ success: true, message: 'User berhasil diperbarui' });
    } catch (err) {
        if (err.code === 'ER_DUP_ENTRY') {
            return res.status(400).json({ success: false, message: 'Username atau email sudah digunakan' });
        }
        res.status(500).json({ success: false, message: err.message });
    }
};

const remove = async (req, res) => {
    try {
        if (req.params.id == req.user.id) {
            return res.status(400).json({ success: false, message: 'Tidak dapat menghapus akun sendiri' });
        }
        await db.query('DELETE FROM users WHERE id = ?', [req.params.id]);
        res.json({ success: true, message: 'User berhasil dihapus' });
    } catch (err) {
        res.status(500).json({ success: false, message: err.message });
    }
};

module.exports = { getAll, getById, create, update, remove };
