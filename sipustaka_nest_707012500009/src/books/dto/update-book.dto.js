import { Transform } from 'class-transformer';
import {
  IsIn,
  IsInt,
  IsNotEmpty,
  IsOptional,
  IsString,
  Max,
  MaxLength,
  Min,
} from 'class-validator';
import { toNumber, trim } from './create-book.dto';

export class UpdateBookDto {
  @IsOptional()
  @Transform(trim)
  @IsString({ message: 'Judul harus berupa teks' })
  @IsNotEmpty({ message: 'Judul wajib diisi' })
  @MaxLength(255, { message: 'Judul maksimal 255 karakter' })
  judul;

  @IsOptional()
  @Transform(trim)
  @IsString({ message: 'Penulis harus berupa teks' })
  @IsNotEmpty({ message: 'Penulis wajib diisi' })
  @MaxLength(255, { message: 'Penulis maksimal 255 karakter' })
  penulis;

  @IsOptional()
  @Transform(trim)
  @IsString({ message: 'Penerbit harus berupa teks' })
  @IsNotEmpty({ message: 'Penerbit wajib diisi' })
  @MaxLength(255, { message: 'Penerbit maksimal 255 karakter' })
  penerbit;

  @IsOptional()
  @Transform(toNumber)
  @IsNotEmpty({ message: 'Tahun terbit wajib diisi' })
  @IsInt({ message: 'Tahun terbit harus berupa angka' })
  @Min(1000, { message: 'Tahun terbit tidak valid' })
  @Max(9999, { message: 'Tahun terbit tidak valid' })
  tahun_terbit;

  @IsOptional()
  @Transform(toNumber)
  @IsNotEmpty({ message: 'Stok wajib diisi' })
  @IsInt({ message: 'Stok harus berupa angka' })
  @Min(0, { message: 'Stok tidak boleh kurang dari 0' })
  stok;

  @IsOptional()
  @IsIn(['PATCH'])
  _method;

  @IsOptional()
  @IsIn(['0', '1', 'true', 'false', true, false], { message: 'Remove file harus bernilai 0 atau 1' })
  remove_file;
}
