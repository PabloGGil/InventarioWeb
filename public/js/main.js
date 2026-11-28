
import { initAdmin }      from '/js/admin.js';
import {estadosConfig}    from './Config/EstadosConfig.js';
import {tEquipoConfig}    from './Config/TequipoConfig.js';
import { APP_ENV }        from './Config/ConfigEntorno.js';


 

document.addEventListener('DOMContentLoaded', () => {

const path = window.location.pathname;
// console.log("----- PATH: " +path);
if (path.includes('Estados')) {
  initAdmin(estadosConfig);
}
if (path.includes('Tequipo')) {
  initAdmin(tEquipoConfig);
}
// if (path.includes('Planes')) {
  //   // Para entidades simples, usar setupCrud directamente
  //   console.log("-----  llamo a la inicializacion de Planes" +path);
  //   initPlanesModule();
  //   // setupCrud(planesConfig);
  // } 
  // if (path.includes('Ejercicio')) {
  //   // Para entidades simples, usar setupCrud directamente
  //   console.log("-----  llamo a la inicializacion de Ejercicio: " +path);  
  //   initAdmin(ejerciciosConfig);
  // }
  // if (path.includes('Usuario')) {
  //   // Para entidades simples, usar setupCrud directamente
  //   console.log("----- llamo a la inicializacion de usuario: " +path);
  //   initAdmin(usuarioConfig);
  // }
  //  if (path.includes('Entrenamiento')) {
  //   // Para entidades simples, usar setupCrud directamente
  //   console.log("-----  llamo a la inicializacion de rutina" +path);
  //   initRutinaModule();
  //   // setupCrud(planesConfig);
  // } 
 }); 