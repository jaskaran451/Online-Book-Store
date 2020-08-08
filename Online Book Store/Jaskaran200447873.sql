use Jaskaran200447873;
show tables;
drop table phase_two;
SET SQL_SAFE_UPDATES = 0; 
SET SQL_MODE = "STRICT_ALL_TABLES";
SET DEFAULT_STORAGE_ENGINE =  INNODB;
create table phase_two
(
user_id			varchar(200),
user_name			varchar(200),
user_email			varchar(200),
location			varchar(200),
profile_image		varchar(200),
social_media		varchar(200),
skills		varchar(200),
user_password		varchar(200)
);

create table book_club
(
user_id			int primary key auto_increment,
first_name		varchar(100),
last_name		varchar(100),
profile_image		varchar(200),
review				varchar(100)
);
delete from book_club;
delete from users;
