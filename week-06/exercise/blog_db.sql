create table if not exists users (
	id bigint generated always as identity primary key,
	name varchar(255) not null,
	email varchar(255) unique not null,
	password_hash varchar(255) not null,
	created_at timestamp not null default current_timestamp
);

create table if not exists categories (
	id bigint generated always as identity primary key,
	
	name varchar(255) not null,
	slug varchar(255) unique not null,

	parent_id bigint,
	foreign key (parent_id) references categories(id)
);

create table if not exists posts (
	id bigint generated always as identity primary key,

	title varchar(255) not null,
	slug varchar(255) unique not null,

	content text not null,

	status varchar(20) not null default 'draft',

	published_at timestamp,

	created_at timestamp not null default current_timestamp,
	updated_at timestamp not null default current_timestamp,

	author_id bigint not null,
	category_id bigint,
	foreign key (author_id) references users(id),
	foreign key (category_id) references categories(id)

	
);

create table if not exists comments (
	id bigint generated always as identity primary key,

	content text not null,

	created_at timestamp not null default current_timestamp,

	post_id bigint not null,
	user_id bigint not null,

	foreign key (post_id) references posts(id),
	foreign key (user_id) references users(id)
);

create table if not exists tags (
	id bigint generated always as identity primary key,

	name varchar(255) unique not null,
	slug varchar(255) unique not null
);

create table if not exists post_tags (
	post_id bigint not null,
	tag_id bigint not null,

	primary key (post_id, tag_id),
	
	foreign key (post_id) references posts(id),
	foreign key (tag_id) references tags(id)
	
);


drop table users;
drop table categories;
drop table posts;
drop table comments;
drop table tags;



