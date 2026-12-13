import { Transform } from 'class-transformer';
import { IsDateString, IsIn, IsInt, IsNotEmpty, IsOptional } from 'class-validator';

export const toNumber = ({ value }) =>
  typeof value === 'string' && value.trim() !== '' ? Number(value) : value;
export const emptyToNull = ({ value }) => (value === '' ? null : value);

export class CreateLoanDto {
  @Transform(toNumber)
  @IsNotEmpty({ message: 'Buku wajib dipilih' })
  @IsInt({ message: 'Buku tidak valid' })
  book_id;

  @IsNotEmpty({ message: 'Tanggal pinjam wajib diisi' })
  @IsDateString({}, { message: 'Tanggal pinjam harus berupa tanggal' })
  tanggal_pinjam;

  @Transform(emptyToNull)
  @IsOptional()
  @IsDateString({}, { message: 'Tanggal kembali harus berupa tanggal' })
  tanggal_kembali;

  @IsNotEmpty({ message: 'Status wajib diisi' })
  @IsIn(['Dipinjam', 'Dikembalikan'], { message: 'Status harus Dipinjam atau Dikembalikan' })
  status;
}
