CREATE DATABASE db_pendaftaran;

USE db_pendaftaran;

CREATE TABLE siswa (
	no_pendaftaran int primary key auto_increment,
    nama varchar (100) NOT NULL,
    alamat varchar (100) NOT NULL,
    jurusan varchar (100) NOT NULL,
    tanggal date NOT NULL,
    agama varchar (100) NOT NULL
);

DESC siswa;