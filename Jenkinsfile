pipeline {
    agent any

    stages {
        stage('Checkout') {
            steps {
                // Récupère la dernière version du code (déjà fait automatiquement
                // par Jenkins avant ce stage, mais explicite ici pour la clarté)
                checkout scm
            }
        }

        stage('Build') {
            steps {
                sh 'docker compose build'
            }
        }

        stage('Deploy') {
            steps {
                // Redémarre les conteneurs avec la nouvelle image. Les données
                // (base de données, images uploadées) sont conservées grâce
                // aux volumes Docker nommés définis dans docker-compose.yml.
                sh 'docker compose up -d'
            }
        }
    }

    post {
        success {
            echo 'Déploiement réussi.'
        }
        failure {
            echo 'Le pipeline a échoué, voir les logs ci-dessus.'
        }
    }
}