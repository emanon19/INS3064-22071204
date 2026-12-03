create table if not exists books (
	id bigint generated always as identity primary key,

	isbn varchar(20) unique,
	title varchar(255) not null,

	publisher varchar(255),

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

	foreign key (book_id) references books(id)
			on delete cascade,
	foreign key (author_id) references authors(id)
			on delete cascade
);

create table if not exists members (
	id bigint generated always as identity primary key,

	member_code varchar(20) unique not null,
	name varchar(255) not null,
	email varchar(255) unique,
	phone varchar(20),

	created_at timestamp not null default current_timestamp
);

create table if not exists borrowings (
	id bigint generated always as identity primary key,

	borrowed_at timestamp not null default current_timestamp,
	due_at timestamp not null,
	returned_at timestamp,
	
	member_id bigint not null,
	book_id bigint not null,

	foreign key (member_id) references members(id),
	foreign key (book_id) references books(id),

	check (returned_at is null or returned_at >= borrowed_at)
	
);


drop table books;
drop table members;
drop table borrowings;
drop table authors;
drop table book_authors;
