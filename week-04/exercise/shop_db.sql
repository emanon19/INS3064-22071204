create table if not exists categories (
	id integer generated always as identity primary key,
	name varchar(30),
	description varchar(100)
);

create table if not exists products (
	id integer generated always as identity primary key,
	name varchar(30),
	price varchar(20),
	stock integer,
	created_at timestamp default current_timestamp,

	category_id integer,
	foreign key (category_id) references categories(id)
);

drop table categories;
drop table products;