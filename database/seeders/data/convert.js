import csv from 'csvtojson';
import { writeFileSync } from 'fs';

const csvFilePath = './colonias.csv'; // ajusta si está en otra ruta

csv({ delimiter: ';' })
  .fromFile(csvFilePath)
  .then((jsonArray) => {
    console.log(`✅ Convertidos ${jsonArray.length} registros`);
    writeFileSync('./colonias.json', JSON.stringify(jsonArray, null, 2));
    console.log('✅ Archivo colonias.json generado');
  })
  .catch(err => {
    console.error('❌ Error al convertir:', err);
  });

