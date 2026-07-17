pipeline {
    agent any

    stages {
        stage('Checkout') {
            steps {
                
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