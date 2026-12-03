create table if not exists books (
	id bigint generated always as identity primary key,
	isbn varchar(20) unique,
	title varchar(255) not null,
	publisher varchar(255),
	publication_year integer,
	created_at timestamp not null default current_timestamp
);

create table if not exists authors (
	id bigint generated always as identity primary key,
	name varchar(255) not null
);

create table if not exists book_authors (
	book_id bigint not null,
	author_id bigint not null,

	primary key (book_id, author_id),

	foreign key (book_id) references books(id) on delete cascade,
	foreign key (author_id) references authors(id) on delete cascade
);

create table if not exists book_copies (
	id bigint generated always as identity primary key,
	book_id bigint not null, 
	barcode varchar(50) unique not null,
	status varchar(20) not null default 'available',

	foreign key (book_id) references books(id) on delete restrict,
	
	constraint book_copy_status_check
		check (status in ('available', 'borrowed'))
);

create table if not exists readers (
	id bigint generated always as identity primary key,
	reader_code varchar(30) unique not null,
	name varchar(255) not null,
	email varchar(255) unique,
	phone varchar(30),
	date_of_birth date,
	created_at timestamp not null default current_timestamp
);

create table if not exists borrowings (
	id bigint generated always as identity primary key,
	reader_id bigint not null,
	book_copy_id bigint not null,
	borrowed_at timestamp not null default current_timestamp,
	due_at timestamp not null,
	returned_at timestamp,

	foreign key (reader_id) references readers(id) on delete restrict,
	foreign key (book_copy_id) references book_copies(id) on delete restrict,
	

	constraint borrowing_dates_check
		check(returned_at is null or returned_at >= borrowed_at)
);

drop table books;
drop table authors;

drop table readers;
drop table borrowings;

drop table book_authors;
drop table book_copies;

