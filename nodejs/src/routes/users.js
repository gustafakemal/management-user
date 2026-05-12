const router = require('express').Router();
const { getAll, getById, create, update, remove } = require('../controllers/userController');
const { authenticate, isAdmin } = require('../middleware/auth');

router.use(authenticate);
router.get('/', getAll);
router.get('/:id', getById);
router.post('/', isAdmin, create);
router.put('/:id', isAdmin, update);
router.delete('/:id', isAdmin, remove);

module.exports = router;
