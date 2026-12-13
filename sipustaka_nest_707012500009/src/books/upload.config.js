import { existsSync, mkdirSync, unlinkSync } from 'node:fs';
import { extname } from 'node:path';
import { diskStorage } from 'multer';
import { validationError } from '../common/validation.pipe';

const UPLOAD_DIR = 'uploads/books';
const MAX_FILE_SIZE = 2 * 1024 * 1024;
const ALLOWED_EXTENSIONS = ['.jpg', '.jpeg', '.png'];

mkdirSync(UPLOAD_DIR, { recursive: true });

export function deleteStoredFile(filePath) {
  if (filePath && existsSync(filePath)) unlinkSync(filePath);
}

export function getCoverFile(files) {
  const cover = files?.cover?.[0] ?? files?.file?.[0];
  if (cover && cover.size > MAX_FILE_SIZE) {
    deleteStoredFile(files?.cover?.[0]?.path);
    deleteStoredFile(files?.file?.[0]?.path);
    throw validationError(cover.fieldname, 'Ukuran file maksimal 2 MB.');
  }
  if (files?.cover?.[0] && files?.file?.[0]) {
    deleteStoredFile(files.file[0].path);
  }
  return cover;
}

export const coverFields = [
  { name: 'cover', maxCount: 1 },
  { name: 'file', maxCount: 1 },
];

export const coverFileOptions = {
  storage: diskStorage({
    destination: UPLOAD_DIR,
    filename: (request, file, callback) => {
      const name = `${Date.now()}-${Math.round(Math.random() * 1e9)}`;
      callback(null, name + extname(file.originalname).toLowerCase());
    },
  }),
  fileFilter: (request, file, callback) => {
    const ext = extname(file.originalname).toLowerCase();
    if (!ALLOWED_EXTENSIONS.includes(ext)) {
      return callback(
        validationError(file.fieldname, 'Tipe file harus gambar dengan ekstensi jpg, jpeg, dan png'),
        false,
      );
    }
    callback(null, true);
  },
};
