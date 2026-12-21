use primitiveWebMail;

create table Message(messageID int not null,constraint 
PK_Message primary key (messageID), subject varchar(48) 
not null, content text not null, senderID int, constraint 
FK_Users foreign key (senderID) references Users(UserID) 
on delete cascade on update cascade,receiverID int, 
constraint FK_User2 foreign key (receiverID) references 
Users(userID) on delete cascade on update cascade, 
timestamp DateTime, isRead boolean);