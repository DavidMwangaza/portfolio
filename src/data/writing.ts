export interface WritingWork {
  id: string;
  title: string;
  subtitle?: string;
  type: "livre" | "scenario" | "essai";
  description: string;
  themes: string[];
  status: "en-cours" | "termine" | "publie";
  excerpt?: string;
}

export const writingWorks: WritingWork[] = [
  {
    id: "justice-243-etincelle",
    title: "Justice 243",
    subtitle: "L'étincelle",
    type: "livre",
    description: "Premier tome d'une saga explorant les thèmes de la justice, de la résilience et de l'éveil citoyen en République Démocratique du Congo. Une histoire qui mêle intrigue, réflexion sociale et espoir de transformation.",
    themes: ["Justice sociale", "Citoyenneté", "Résilience", "Transformation sociétale", "RDC"],
    status: "termine",
    excerpt: "Dans un pays où la justice semble être un privilège plutôt qu'un droit, une étincelle suffit parfois à embraser toute une génération..."
  },
  {
    id: "justice-243-generation",
    title: "Justice 243",
    subtitle: "La génération du vrai",
    type: "livre",
    description: "Suite de 'L'étincelle', ce second tome approfondit la quête de vérité et d'authenticité d'une génération déterminée à changer le cours de l'histoire de leur pays.",
    themes: ["Vérité", "Génération Y/Z", "Activisme", "Changement social", "Leadership"],
    status: "en-cours",
    excerpt: "La vérité n'est pas toujours confortable, mais elle est le seul chemin vers une justice durable..."
  }
];
