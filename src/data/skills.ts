export interface Skill {
  category: string;
  items: string[];
  icon: string;
}

export const skills: Skill[] = [
  {
    category: "Langages de programmation",
    items: ["Java", "C++", "Kotlin", "SQL"],
    icon: "💻"
  },
  {
    category: "Développement Web",
    items: ["Astro", "HTML/CSS", "JavaScript", "TypeScript", "Tailwind CSS", "PHP", "WordPress"],
    icon: "🌐"
  },
  {
    category: "Développement Mobile",
    items: ["Android Studio", "Applications Android natives", "Firebase", "Mobile Money Integration"],
    icon: "📱"
  },
  {
    category: "Intelligence Artificielle",
    items: ["Machine Learning", "Détection de visages", "Intégration de modèles ML"],
    icon: "🤖"
  },
  {
    category: "Sécurité",
    items: ["Chiffrement/Déchiffrement", "Sécurité mobile", "Protection de données"],
    icon: "🔒"
  },
  {
    category: "Outils & Technologies",
    items: ["Git/GitHub", "API REST", "UML", "Merise", "Systèmes d'exploitation"],
    icon: "🛠️"
  },
  {
    category: "Méthodologies",
    items: ["Analyse de besoins", "Conception de systèmes", "Rédaction technique", "Résolution de problèmes"],
    icon: "📊"
  }
];
