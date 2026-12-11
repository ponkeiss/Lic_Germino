create database encuesta;

use encuesta;

create table administradores(
ID 			int		 			primary 	key auto_increment,
usuario	varchar(45)			not null unique,
contrasena	varchar(225) 		not null,
imagen		varchar(225)		null	default '../img/gato_german.jpg'
);


create table encuesta(
ID					int				primary key auto_increment,
edad				tinyint			not null,
sexo				enum('femenino', 'masculino') not null,
grado_escolar		enum('ninguno', 'secundaria', 'preparatoria', 'universidad') not null,
horas_general		tinyint			not null,
cant_app_pro		tinyint			not null,
cant_app_no_pro		tinyint			not null,
edad_pri_tel		tinyint			not null,
afecta_escuela		enum('si','medianamente', 'no', 'no aplica') not null,
sin_telefono		enum('mal', 'normal', 'bien') not null,
uso_telefono		enum('entretenimiento', 'estudio','trabajo') not null,
moderacion			enum('saludable', 'moderada', 'excesivo') not null,
uso_dormir			enum('si','a veces', 'no') not null,
afecta_dormir		enum('nada', 'poco', 'mucho') not null,
horas_produc		tinyint			not null,
horas_no_produc		tinyint			not null
);


create table aplicaciones(
ID					int				primary key auto_increment,
nombre				varchar(60)		not null unique,
zona_productiva 	enum('productivo', 'no productivo') not null,
descripcion			text			null,
agregado			tinyint(1) 		not null default 1
);

create table detalle_encuesta(
ID 					int				primary key auto_increment,
encuesta_ID			int				not null,
aplicaciones_ID		int				not null,
foreign key (encuesta_ID) references encuesta(ID),
foreign key (aplicaciones_ID) references aplicaciones(ID)
);

insert administradores(usuario, contrasena, imagen) values('admin123', '$2y$10$KFBg.qetVfJdj2xjqSP3K.V9BIEN9d7JsJIk.eV/wqP7bLSctYP5C', '../img/gato_german.jpg');
insert into aplicaciones(nombre, zona_productiva, descripcion) values('Instragram','no productivo','Una app de redes sociales');
insert into aplicaciones(nombre, zona_productiva, descripcion) values('Duolingo','productivo','Una app para aprender idiomas');
insert into aplicaciones(nombre, zona_productiva, descripcion) values('Epic game','no productivo','Una app para descargar juegos');
select*from detalle_encuesta;