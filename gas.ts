interface GasStation {
  name: string;
  petrol: number;
  diesel: number;
  kerosene: number;
}

const stations: GasStation[] = [
  { name: "Shell", petrol: 178.28, diesel: 166.54, kerosene: 152.78 },
  { name: "TotalEnergies", petrol: 178.28, diesel: 166.54, kerosene: 152.78 },
  { name: "Rubis", petrol: 178.28, diesel: 166.54, kerosene: 152.78 },
  { name: "National Oil", petrol: 178.28, diesel: 166.54, kerosene: 152.78 },
  { name: "Ola Energy", petrol: 178.28, diesel: 166.54, kerosene: 152.78 },
  { name: "Gulf Energy", petrol: 178.28, diesel: 166.54, kerosene: 152.78 }
];

const tableBody = document.querySelector<HTMLTableSectionElement>("#gasTable tbody");

stations.forEach(station => {
  const row = document.createElement("tr");
  row.innerHTML = `
    <td>${station.name}</td>
    <td>${station.petrol}</td>
    <td>${station.diesel}</td>
    <td>${station.kerosene}</td>
  `;
  tableBody?.appendChild(row);
});