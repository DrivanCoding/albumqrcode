/*==============================================================*/
/* Nom de SGBD :  MySQL 5.0                                     */
/* Date de création :  13/01/2025 21:08:13                      */
/*==============================================================*/

drop table if exists couriel;
drop table if exists service;
drop table if exists tasks;
drop table if exists type;
drop table if exists user;

/*==============================================================*/
/* Table : couriel                                              */
/*==============================================================*/
create table couriel
(
   idCouriel            int not null auto_increment,
   id_user              int,
   idService            int,
   idType               int not null,
   userDest             int, -- Nouvelle colonne ajoutée
   objectCouriel        varchar(254),
   description          varchar(254),
   primary key (idCouriel)
);

/*==============================================================*/
/* Table : service                                              */
/*==============================================================*/
create table service
(
   idService            int not null auto_increment,
   labelService         varchar(254),
   Description          varchar(254),
   primary key (idService)
);

/*==============================================================*/
/* Table : tasks                                                */
/*==============================================================*/
create table tasks
(
   idTask               int not null auto_increment,
   labelTask            varchar(254),
   statusTask           enum('0', '1', '2'), -- Modification en type ENUM
   descriptionTask      varchar(254),
   primary key (idTask)
);

/*==============================================================*/
/* Table : type                                                 */
/*==============================================================*/
create table type
(
   idType               int not null auto_increment,
   code                 varchar(254),
   labelType            varchar(254),
   primary key (idType)
);

/*==============================================================*/
/* Table : user                                                 */
/*==============================================================*/
create table user
(
   id_user              int not null auto_increment,
   idService            int,
   idTask               int not null,
   nom_user             varchar(254),
   prenom_user          varchar(254),
   email_user           varchar(254),
   tel_user             int,
   pwd                  varchar(254),
   img_user             varchar(254),
   profil_user          enum('1', '2'), -- Modification en type ENUM
   primary key (id_user)
);

/*==============================================================*/
/* Ajout des clés étrangères via ALTER TABLE                    */
/*==============================================================*/
alter table couriel add constraint FK_Couriel_Type foreign key (idType)
      references type (idType) on delete restrict on update restrict;

alter table couriel add constraint FK_Couriel_User foreign key (id_user)
      references user (id_user) on delete restrict on update restrict;

alter table couriel add constraint FK_Couriel_Service foreign key (idService)
      references service (idService) on delete restrict on update restrict;

alter table couriel add constraint FK_Couriel_UserDest foreign key (userDest)
      references user (id_user) on delete restrict on update restrict;

alter table user add constraint FK_User_Service foreign key (idService)
      references service (idService) on delete restrict on update restrict;

alter table user add constraint FK_User_Tasks foreign key (idTask)
      references tasks (idTask) on delete restrict on update restrict;
