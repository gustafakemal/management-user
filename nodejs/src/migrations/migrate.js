require('dotenv').config({ path: require('path').join(__dirname, '../../.env') });
const mysql = require('mysql2/promise');
const bcrypt = require('bcryptjs');

async function migrate() {
    const connection = await mysql.createConnection({
        host: process.env.DB_HOST,
        user: process.env.DB_USER,
        password: process.env.DB_PASSWORD,
        multipleStatements: true,
    });

    console.log('Running migrations...');

    await connection.query(`CREATE DATABASE IF NOT EXISTS \`${process.env.DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`);
    await connection.query(`USE \`${process.env.DB_NAME}\``);

    await connection.query(`
        CREATE TABLE IF NOT EXISTS users (
            id          INT PRIMARY KEY AUTO_INCREMENT,
            name        VARCHAR(100) NOT NULL,
            username    VARCHAR(50)  NOT NULL UNIQUE,
            email       VARCHAR(100) NOT NULL UNIQUE,
            password    VARCHAR(255) NOT NULL,
            role        ENUM('admin','staff') NOT NULL DEFAULT 'staff',
            is_active   TINYINT(1)   NOT NULL DEFAULT 1,
            created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    `);

    await connection.query(`
        CREATE TABLE IF NOT EXISTS employees (
            id          INT PRIMARY KEY AUTO_INCREMENT,
            employee_id VARCHAR(20)  NOT NULL UNIQUE,
            name        VARCHAR(100) NOT NULL,
            gender      ENUM('male','female') NOT NULL,
            birth_date  DATE,
            address     TEXT,
            phone       VARCHAR(20),
            department  VARCHAR(100),
            position    VARCHAR(100),
            join_date   DATE,
            photo       VARCHAR(255),
            created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    `);

    const hashed = await bcrypt.hash('admin123', 12);
    await connection.query(`
        INSERT IGNORE INTO users (name, username, email, password, role)
        VALUES ('Administrator', 'admin', 'admin@example.com', '${hashed}', 'admin')
    `);

    console.log('Migration completed successfully.');
    console.log('Default admin → username: admin | password: admin123');
    await connection.end();
}

migrate().catch(err => {
    console.error('Migration failed:', err.message);
    process.exit(1);
});
