import {
  Dependencies,
  ForbiddenException,
  Injectable,
  NotFoundException,
} from '@nestjs/common';
import { getRepositoryToken } from '@nestjs/typeorm';
import { Book } from '../books/book.entity';
import { validationError } from '../common/validation.pipe';
import { Loan } from './loan.entity';

@Injectable()
@Dependencies(getRepositoryToken(Loan), getRepositoryToken(Book))
export class LoansService {
  constructor(loansRepository, booksRepository) {
    this.loansRepository = loansRepository;
    this.booksRepository = booksRepository;
  }

  toResponse(loan) {
    return {
      id: loan.id,
      book_id: loan.book_id,
      user_id: loan.user_id,
      tanggal_pinjam: loan.tanggal_pinjam,
      tanggal_kembali: loan.tanggal_kembali,
      status: loan.status,
      created_at: loan.created_at,
      updated_at: loan.updated_at,
    };
  }

  async ensureBookExists(bookId) {
    const book = await this.booksRepository.findOne({ where: { id: bookId } });
    if (!book) throw validationError('book_id', 'Buku tidak ditemukan');
  }

  async findOwnedLoan(id, userId) {
    const loan = await this.loansRepository.findOne({ where: { id: Number(id) || 0 } });
    if (!loan) throw new NotFoundException('Loan tidak ditemukan');
    if (loan.user_id !== Number(userId)) {
      throw new ForbiddenException('Anda tidak memiliki izin untuk mengubah loan ini');
    }
    return loan;
  }

  async findAll(userId) {
    const loans = await this.loansRepository.find({
      where: { user_id: Number(userId) },
      order: { created_at: 'DESC', id: 'DESC' },
    });
    return loans.map((loan) => this.toResponse(loan));
  }

  async findOne(id, userId) {
    return this.toResponse(await this.findOwnedLoan(id, userId));
  }

  async create(data, userId) {
    await this.ensureBookExists(data.book_id);
    const loan = await this.loansRepository.save(
      this.loansRepository.create({
        book_id: data.book_id,
        user_id: Number(userId),
        tanggal_pinjam: data.tanggal_pinjam,
        tanggal_kembali: data.tanggal_kembali ?? null,
        status: data.status,
      }),
    );
    return this.findOne(loan.id, userId);
  }

  async update(id, data, userId) {
    const loan = await this.findOwnedLoan(id, userId);

    if (data.book_id !== undefined) {
      await this.ensureBookExists(data.book_id);
      loan.book_id = data.book_id;
    }
    ['tanggal_pinjam', 'tanggal_kembali', 'status'].forEach((field) => {
      if (data[field] !== undefined) loan[field] = data[field];
    });

    await this.loansRepository.save(loan);
    return this.findOne(loan.id, userId);
  }

  async remove(id, userId) {
    const loan = await this.findOwnedLoan(id, userId);
    await this.loansRepository.remove(loan);
    return { message: 'Loan berhasil dihapus' };
  }
}
