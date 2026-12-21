use primitiveWebMail;

create table Users(userID int auto_increment, constraint PK_User primary key 
(userID), firstName varchar(24), lastName varchar(36), 
email varchar(48), hash varchar(256), age int);