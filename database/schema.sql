CREATE TABLE  formateurs (
    id INT primary key  auto_increment ,
    nom_prenom  varchar(150) not null ,
    Email  varchar(150) not null unique 
);

    
 CREATE Table sujets(
    id int primary key auto_increment , 
    titre varchar(150) not null ,
      Catégorie enum('front', 'back', 'bdd', 'outils' , 'soft_skills'),
      Difficulte enum('1', '2','3'),
      Description_s text,
      Date_creation DATE DEFAULT (CURDATE()),
      Formateur_id  int not null,
      foreign key (Formateur_id) references formateurs(id),
 );

 CREATE Table apprenants(
   id int  primary key  auto_increment,
    Nom_prenom varchar(150) not null ,
    Email  VARCHAR(150) not null unique,
    Classe varchar(50) default "A1"
 )
  CREATE Table presentations(
     id int  primary key auto_increment,
     sujet text not null ,
    Date_présentation DATE not null ,
    Note DECIMAL(4,2) default null , CHECK ( Note BETWEEN 0 and 20) ,
    Feedback text NULL ,
    apprenant_id  INT not null,
    sujet_id INT NOT NULL ,
    foreign KEY(apprenant_id) references apprenants(id) on DELETE CASCADE,
    FOREIGN KEY (sujet_id) references sujets(id) on delete rest 
   );
   ALTER table presentation
add foreign KEY(apprenant_id) references apprenants(id) on DELETE CASCADE,
add  Foreign Key (sujet_id) REFERENCES sujets(id) on delete RESTRICT;
   
