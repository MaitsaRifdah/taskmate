
import { initializeApp } from "firebase/app";
import { getAuth } from "firebase/auth";

const firebaseConfig = {
    apiKey: "AIzaSyC4T54oyG_djhnaMRIHFkPjLdiAGfnBIjg",
    authDomain: "taskmate-f6e7f.firebaseapp.com",
    projectId: "taskmate-f6e7f",
    storageBucket: "taskmate-f6e7f.firebasestorage.app",
    messagingSenderId: "76014593599",
    appId: "1:76014593599:web:3c568f6fea0b810371fa8a",
    measurementId: "G-K6CG1CTQ9G"
};

const app = initializeApp(firebaseConfig);

export const auth = getAuth(app);
