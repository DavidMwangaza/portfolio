export interface Research {
  id: string;
  title: string;
  type: "memoire" | "presentation" | "publication";
  description: string;
  methodology: string;
  contributions: string[];
  date: string;
  keywords: string[];
}

export const researchWorks: Research[] = [
  {
    id: "memoire-alerte-medicale",
    title: "Système d'Alerte Médicale Géolocalisée pour Zones Urbaines",
    type: "memoire",
    description: "Étude et développement d'un système d'alerte médicale communautaire adapté au contexte de Lubumbashi, analysant les défis de la santé publique et proposant une solution technologique innovante.",
    methodology: "Recherche qualitative et quantitative, analyse des besoins, conception UML, développement itératif, tests utilisateurs",
    contributions: [
      "Analyse approfondie des défis de santé publique à Lubumbashi",
      "Architecture système adaptée au contexte local",
      "Protocoles de sécurité et confidentialité des données médicales",
      "Évaluation de l'impact communautaire"
    ],
    date: "2025",
    keywords: ["Santé mobile", "Géolocalisation", "Urgences médicales", "Android", "Impact social"]
  },
  {
    id: "paiement-mobile-education",
    title: "Digitalisation des Paiements Académiques en RDC",
    type: "memoire",
    description: "Recherche sur l'intégration du Mobile Money dans le secteur éducatif congolais, avec analyse des contraintes techniques, sécuritaires et socio-économiques.",
    methodology: "Étude de marché, analyse des solutions existantes, conception de système sécurisé, tests de performance",
    contributions: [
      "Cartographie de l'écosystème Mobile Money en RDC",
      "Protocoles de sécurité pour transactions académiques",
      "Interface utilisateur adaptée au contexte local",
      "Recommandations pour adoption massive"
    ],
    date: "2024",
    keywords: ["Mobile Money", "FinTech", "Éducation", "Sécurité", "UX/UI"]
  }
];
