const router = require('express').Router();
const fs = require('fs');
const path = require('path');
const multer = require('multer');
const { getAll, getById, create, update, remove } = require('../controllers/employeeController');
const { authenticate } = require('../middleware/auth');

const uploadPath = path.join(__dirname, '../../uploads');

if (!fs.existsSync(uploadPath)) {
    fs.mkdirSync(uploadPath, { recursive: true });
}

const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        cb(null, uploadPath);
    },
    filename: (req, file, cb) => {
        const ext = path.extname(file.originalname).toLowerCase();
        cb(null, `emp_${Date.now()}${ext}`);
    },
});

const fileFilter = (req, file, cb) => {
    const allowed = ['image/jpeg', 'image/jpg'];

    if (allowed.includes(file.mimetype)) {
        cb(null, true);
    } else {
        cb(new Error('Hanya file JPG/JPEG yang diizinkan'), false);
    }
};

const upload = multer({
    storage,
    fileFilter,
    limits: {
        fileSize: 300 * 1024,
    },
});

router.use(authenticate);
router.get('/', getAll);
router.get('/:id', getById);
router.post('/', upload.single('photo'), create);
router.put('/:id', upload.single('photo'), update);
router.delete('/:id', remove);

module.exports = router;
