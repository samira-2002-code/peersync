 PeerSync Backend 
PeerSync est une plateforme de peer-learning dédiée aux apprenants de l'ENAA.  
Le projet permet aux étudiants de publier des demandes d'aide et aux tuteurs de les prendre en charge.


- Création des tables MySQL :
  - users
  - skills
  - user_skills
  - help_requests

- Connexion PDO avec MySQL

- Entity User

- Entity HelpRequest

- Enum Status :
  - EN_ATTENTE
  - ASSIGNE
  - RESOLUE

- Gestion des compétences des utilisateurs

- Création d’une demande d’aide

- Assignation d’un ticket à un tuteur

- Résolution d’un ticket

- Dashboard des tickets

- Interface simple avec Tailwind CSS



```plaintext
peersync-backend/
├── config/
├── src/
│   ├── Entities/
│   ├── Enums/
│   └── Repositories/
├── scripts/
├── public/
└── README.md


