import { Transform } from 'class-transformer';
import { IsInt, IsNotEmpty, IsString, Max, MaxLength, Min } from 'class-validator';

export const trim = ({ value }) => (typeof value === 'string' ? value.trim() : value);
export const toNumber = ({ value }) =>
  typeof value === 'string' && value.trim() !== '' ? Number(value) : value;

export class CreateBookDto {
  @Transform(trim)
  @IsString({ message: 'Judul harus berupa teks' })
  @IsNotEmpty({ message: 'Judul wajib diisi' })
  @MaxLength(255, { message: 'Judul maksimal 255 karakter' })
  judul;

  @Transform(trim)
  @IsString({ message: 'Penulis harus berupa teks' })
  @IsNotEmpty({ message: 'Penulis wajib diisi' })
  @MaxLength(255, { message: 'Penulis maksimal 255 karakter' })
  penulis;

  @Transform(trim)
  @IsString({ message: 'Penerbit harus berupa teks' })
  @IsNotEmpty({ message: 'Penerbit wajib diisi' })
  @MaxLength(255, { message: 'Penerbit maksimal 255 karakter' })
  penerbit;

  @Transform(toNumber)
  @IsNotEmpty({ message: 'Tahun terbit wajib diisi' })
  @IsInt({ message: 'Tahun terbit harus berupa angka' })
  @Min(1000, { message: 'Tahun terbit tidak valid' })
  @Max(9999, { message: 'Tahun terbit tidak valid' })
  tahun_terbit;

  @Transform(toNumber)
  @IsNotEmpty({ message: 'Stok wajib diisi' })
  @IsInt({ message: 'Stok harus berupa angka' })
  @Min(0, { message: 'Stok tidak boleh kurang dari 0' })
  stok;
}
