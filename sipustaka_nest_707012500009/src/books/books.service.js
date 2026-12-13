import { Dependencies, Injectable, NotFoundException } from '@nestjs/common';
import { ConfigService } from '@nestjs/config';
import { getRepositoryToken } from '@nestjs/typeorm';
import { existsSync } from 'node:fs';
import { Book } from './book.entity';
import { deleteStoredFile } from './upload.config';

@Injectable()
@Dependencies(getRepositoryToken(Book), ConfigService)
export class BooksService {
  constructor(booksRepository, config) {
    this.booksRepository = booksRepository;
    this.config = config;
  }

  toResponse(book) {
    const appUrl = this.config.get('APP_URL') || 'http://localhost:3000';
    return {
      id: book.id,
      judul: book.judul,
      penulis: book.penulis,
      penerbit: book.penerbit,
      tahun_terbit: book.tahun_terbit,
      stok: book.stok,
      file_name: book.file_name,
      cover_url: book.cover ? `${appUrl}/api/books/${book.id}/cover` : null,
      created_at: book.created_at,
      updated_at: book.updated_at,
    };
  }

  async findEntity(id) {
    const book = await this.booksRepository.findOne({ where: { id: Number(id) || 0 } });
    if (!book) throw new NotFoundException('Books tidak ditemukan');
    return book;
  }

  async findAll() {
    const books = await this.booksRepository.find({ order: { created_at: 'DESC', id: 'DESC' } });
    return books.map((book) => this.toResponse(book));
  }

  async findOne(id) {
    return this.toResponse(await this.findEntity(id));
  }

  async create(data, file) {
    const book = await this.booksRepository.save(
      this.booksRepository.create({
        judul: data.judul,
        penulis: data.penulis,
        penerbit: data.penerbit,
        tahun_terbit: data.tahun_terbit,
        stok: data.stok,
        file_name: file ? file.originalname : null,
        cover: file ? file.path : null,
      }),
    );
    return this.findOne(book.id);
  }

  async update(id, data, file) {
    let book;
    try {
      book = await this.findEntity(id);
    } catch (error) {
      deleteStoredFile(file?.path);
      throw error;
    }

    ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok'].forEach((field) => {
      if (data[field] !== undefined) book[field] = data[field];
    });

    if (file) {
      deleteStoredFile(book.cover);
      book.file_name = file.originalname;
      book.cover = file.path;
    } else if (['1', 'true', true].includes(data.remove_file)) {
      deleteStoredFile(book.cover);
      book.file_name = null;
      book.cover = null;
    }

    await this.booksRepository.save(book);
    return this.findOne(book.id);
  }

  async remove(id) {
    const book = await this.findEntity(id);
    deleteStoredFile(book.cover);
    await this.booksRepository.remove(book);
    return { message: 'Book berhasil dihapus' };
  }

  async findCover(id) {
    const book = await this.findEntity(id);
    if (!book.cover || !existsSync(book.cover)) {
      throw new NotFoundException('File tidak ditemukan');
    }
    return book;
  }
}
