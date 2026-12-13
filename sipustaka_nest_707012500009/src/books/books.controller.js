import {
  Bind,
  Body,
  Controller,
  Delete,
  Dependencies,
  Get,
  HttpCode,
  HttpStatus,
  Param,
  Patch,
  Post,
  Res,
  UploadedFiles,
  UseGuards,
  UseInterceptors,
} from '@nestjs/common';
import { FileFieldsInterceptor } from '@nestjs/platform-express';
import { resolve } from 'node:path';
import { JwtAuthGuard } from '../auth/jwt-auth.guard';
import { validationPipe } from '../common/validation.pipe';
import { BooksService } from './books.service';
import { CreateBookDto } from './dto/create-book.dto';
import { UpdateBookDto } from './dto/update-book.dto';
import { coverFields, coverFileOptions, getCoverFile } from './upload.config';

@Controller('books')
@Dependencies(BooksService)
export class BooksController {
  constructor(booksService) {
    this.booksService = booksService;
  }

  @Get()
  findAll() {
    return this.booksService.findAll();
  }

  @Get(':id')
  @Bind(Param('id'))
  findOne(id) {
    return this.booksService.findOne(id);
  }

  @Get(':id/cover')
  @Bind(Param('id'), Res())
  async showCover(id, response) {
    const book = await this.booksService.findCover(id);
    response.setHeader(
      'Content-Disposition',
      `inline; filename="${encodeURIComponent(book.file_name)}"`,
    );
    return response.sendFile(resolve(book.cover));
  }

  @Post()
  @UseGuards(JwtAuthGuard)
  @UseInterceptors(FileFieldsInterceptor(coverFields, coverFileOptions))
  @Bind(Body(validationPipe(CreateBookDto)), UploadedFiles())
  create(body, files) {
    return this.booksService.create(body, getCoverFile(files));
  }

  @Post(':id')
  @HttpCode(HttpStatus.OK)
  @UseGuards(JwtAuthGuard)
  @UseInterceptors(FileFieldsInterceptor(coverFields, coverFileOptions))
  @Bind(Param('id'), Body(validationPipe(UpdateBookDto)), UploadedFiles())
  updateFromForm(id, body, files) {
    return this.booksService.update(id, body, getCoverFile(files));
  }

  @Patch(':id')
  @UseGuards(JwtAuthGuard)
  @UseInterceptors(FileFieldsInterceptor(coverFields, coverFileOptions))
  @Bind(Param('id'), Body(validationPipe(UpdateBookDto)), UploadedFiles())
  update(id, body, files) {
    return this.booksService.update(id, body, getCoverFile(files));
  }

  @Delete(':id')
  @UseGuards(JwtAuthGuard)
  @Bind(Param('id'))
  remove(id) {
    return this.booksService.remove(id);
  }
}
