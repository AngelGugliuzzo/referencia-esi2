create database consecionarioDB;
use consecionarioDB;

create TABLE personas (id int primary KEy AUTO_INCREMENT NOT null, nombre varchar(40) not null,edad int not null)
create TABLE autos (id int primary KEy AUTO_INCREMENT NOT null, modelo varchar(40) not null, marca varchar(40) not null, id_persona int)
autos en plural, id persona en singular


alter table autos add CONSTRAINT fk_autos FOREIGN KEY (id_persona) REFERENCES personas (id);

INSERT INTO `personas` (`id`, `nombre`, `edad`) VALUES (NULL, 'juanito', '8');
INSERT INTO `autos` (`id`, `modelo`, `marca`, `id_persona`) VALUES (NULL, 'ford', 'fiesta', NULL);
INSERT INTO `autos` (`id`, `modelo`, `marca`, `id_persona`) VALUES (NULL, 'renault', 'alaskan', NULL);

-- consultas join
-- le damos un alias a cada columna, en este caso le damos una letra, se unas una letra

select *
FROM autos a
JOIN personas p
 p.id=a.id_persona;    

 -- la id de personas con la foreing key de autos

 select a.id, p.nombre, a.modelo, a.marca
FROM autos a
JOIN personas p
 on p.id=a.id_persona;

UPDATE `autos` SET `id_persona` = '3' WHERE `autos`.`id` = 5;


 where 
