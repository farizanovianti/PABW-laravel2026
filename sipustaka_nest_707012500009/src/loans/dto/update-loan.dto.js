import { Transform } from 'class-transformer';
import { IsDateString, IsIn, IsInt, IsNotEmpty, IsOptional } from 'class-validator';
import { emptyToNull, toNumber } from './create-loan.dto';

export class UpdateLoanDto {
  @IsOptional()
  @Transform(toNumber)
  @IsNotEmpty({ message: 'Buku wajib dipilih' })
  @IsInt({ message: 'Buku tidak valid' })
  book_id;

  @IsOptional()
  @IsNotEmpty({ message: 'Tanggal pinjam wajib diisi' })
  @IsDateString({}, { message: 'Tanggal pinjam harus berupa tanggal' })
  tanggal_pinjam;

  @Transform(emptyToNull)
  @IsOptional()
  @IsDateString({}, { message: 'Tanggal kembali harus berupa tanggal' })
  tanggal_kembali;

  @IsOptional()
  @IsIn(['Dipinjam', 'Dikembalikan'], { message: 'Status harus Dipinjam atau Dikembalikan' })
  status;

  @IsOptional()
  @IsIn(['PATCH'])
  _method;
}
