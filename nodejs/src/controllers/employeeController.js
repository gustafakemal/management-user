const db = require('../config/database');
const fs = require('fs');
const path = require('path');

const uploadsDir = path.join(__dirname, '../../../uploads');

const deletePhoto = (filename) => {
    if (!filename) return;
    const filePath = path.join(uploadsDir, filename);
    if (fs.existsSync(filePath)) fs.unlinkSync(filePath);
};

const getAll = async (req, res) => {
    try {
        const [rows] = await db.query('SELECT * FROM employees ORDER BY created_at DESC');
        res.json({ success: true, data: rows });
    } catch (err) {
        res.status(500).json({ success: false, message: err.message });
    }
};

const getById = async (req, res) => {
    try {
        const [rows] = await db.query('SELECT * FROM employees WHERE id = ?', [req.params.id]);
        if (!rows.length) return res.status(404).json({ success: false, message: 'Pegawai tidak ditemukan' });
        res.json({ success: true, data: rows[0] });
    } catch (err) {
        res.status(500).json({ success: false, message: err.message });
    }
};

const create = async (req, res) => {
    try {
        const { employee_id, name, gender, birth_date, address, phone, department, position, join_date } = req.body;
        const photo = req.file ? req.file.filename : null;

        const [result] = await db.query(
            `INSERT INTO employees (employee_id, name, gender, birth_date, address, phone, department, position, join_date, photo)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
            [employee_id, name, gender, birth_date || null, address, phone, department, position, join_date || null, photo]
        );
        res.status(201).json({ success: true, message: 'Pegawai berhasil ditambahkan', id: result.insertId });
    } catch (err) {
        if (req.file) deletePhoto(req.file.filename);
        if (err.code === 'ER_DUP_ENTRY') {
            return res.status(400).json({ success: false, message: 'ID Pegawai sudah digunakan' });
        }
        res.status(500).json({ success: false, message: err.message });
    }
};

const update = async (req, res) => {
    try {
        const { employee_id, name, gender, birth_date, address, phone, department, position, join_date } = req.body;

        let oldPhoto = null;
        if (req.file) {
            const [old] = await db.query('SELECT photo FROM employees WHERE id = ?', [req.params.id]);
            if (old.length) oldPhoto = old[0].photo;
        }

        let query = `UPDATE employees SET employee_id=?, name=?, gender=?, birth_date=?, address=?, phone=?, department=?, position=?, join_date=?`;
        let params = [employee_id, name, gender, birth_date || null, address, phone, department, position, join_date || null];

        if (req.file) {
            query += ', photo=?';
            params.push(req.file.filename);
        }

        query += ' WHERE id=?';
        params.push(req.params.id);

        await db.query(query, params);
        if (req.file && oldPhoto) deletePhoto(oldPhoto);

        res.json({ success: true, message: 'Pegawai berhasil diperbarui' });
    } catch (err) {
        if (req.file) deletePhoto(req.file.filename);
        if (err.code === 'ER_DUP_ENTRY') {
            return res.status(400).json({ success: false, message: 'ID Pegawai sudah digunakan' });
        }
        res.status(500).json({ success: false, message: err.message });
    }
};

const remove = async (req, res) => {
    try {
        const [rows] = await db.query('SELECT photo FROM employees WHERE id = ?', [req.params.id]);
        if (rows.length) deletePhoto(rows[0].photo);
        await db.query('DELETE FROM employees WHERE id = ?', [req.params.id]);
        res.json({ success: true, message: 'Pegawai berhasil dihapus' });
    } catch (err) {
        res.status(500).json({ success: false, message: err.message });
    }
};

module.exports = { getAll, getById, create, update, remove };
