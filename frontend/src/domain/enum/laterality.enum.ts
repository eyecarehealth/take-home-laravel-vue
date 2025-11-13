export enum Laterality {
  OD = "OD",
  OE = "OE",
  AO = "AO",
}

export const LateralityLabels: Record<Laterality, string> = {
  [Laterality.OD]: "Olho Direito",
  [Laterality.OE]: "Olho Esquerdo",
  [Laterality.AO]: "Ambos",
};
