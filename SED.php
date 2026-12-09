pipeline {
    agent any
 
    stages {
        stage('Checkout') {
            steps {
                echo 'Code retrieved from GitHub'
            }
        }
 
        stage('Run Python') {
            steps {
                bat '"C:\\Users\\Rudradev\\AppData\\Local\\Programs\\Python\\Python314\\python.exe" hello.py' 
            }
        }
    }
}
