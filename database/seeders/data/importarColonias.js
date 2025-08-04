'use strict';
//importar colonias en la base de datos desde el archivo csv convertido a json
import fs from 'fs';
import mysql from 'mysql2/promise';

const coloniasData = JSON.parse(fs.readFileSync('./colonias.json', 'utf8'));

const connection = await mysql.createConnection({
  host: 'localhost',
  user: 'root',             
  password: 'sacmexEve', 
  database: 'sacmex' 
});

const [alcaldias] = await connection.execute('SELECT id, nombre FROM alcaldias');

let insertadas = 0;
let saltadas = 0;


for (const colonia of coloniasData) {
  const nombreColonia = colonia["Colonia name"]?.trim();
  const codigoPostal = colonia["Colonia code"]?.trim();
  const nombreAlcaldia = colonia["Municipality name"]?.trim();

  if (!nombreColonia || !codigoPostal || !nombreAlcaldia) {
    console.warn('⚠️ Datos incompletos, omitiendo registro');
    saltadas++;
    continue;
  }

  const alcaldia = alcaldias.find(a => a.nombre.trim().toLowerCase() === nombreAlcaldia.toLowerCase());

  if (!alcaldia) {
    console.warn(`⚠️ Alcaldía no encontrada: ${nombreAlcaldia}`);
    saltadas++;
    continue;
  }

  try {
    await connection.execute(
      `INSERT INTO colonias (nombre, codigo_postal, alcaldia_id)
       VALUES (?, ?, ?)`,
      [nombreColonia, codigoPostal, alcaldia.id]
    );
    insertadas++;
    console.log(`✅ Insertada: ${nombreColonia}`);
  } catch (err) {
    console.error(`❌ Error insertando ${nombreColonia}:`, err.message);
    saltadas++;
  }
}

await connection.end();
console.log(`🎉 Importación finalizada. Total: ${insertadas} insertadas, ${saltadas} omitidas.`);
