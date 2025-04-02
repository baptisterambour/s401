export interface Incident {
    idIncident: number;
    niveauIncident: number;
    intitule: string;
    date: string;
    heure: string;
    detailTechnique: string;
    autreRemarque: string | null;
    dateSolution: string | null;
    heureSolution: string | null;
    solutionApportee: string | null;
    conseilAVenir: string | null;
    status: boolean;
  }
  
  export async function fetchIncidents(): Promise<Incident[]> {
    try {
      const response = await fetch("https://linserv-info-01/~rl303414/S401/fetchIncidents.php");
      const data = await response.json();
      return data;
    } catch (error) {
      console.error("Erreur lors de la récupération des incidents", error);
      throw error;
    }
  }