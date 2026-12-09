<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Option;

class OptionSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            'In evidenza' => [
                'Unico proprietario',
                'Tagliandi documentati',
                'Tagliando appena eseguito',
                'Pronta consegna',
                'Garanzia commerciale inclusa',
                'Non fumatori',
                'Doppie chiavi',
                'Chilometraggio documentato',
                'Veicolo aziendale',
                'IVA esposta',
                'Possibilità di permuta',
                'Possibilità di finanziamento',
                'Promozione in corso',
            ],

            'Comfort' => [
                'Climatizzatore manuale',
                'Climatizzatore automatico',
                'Climatizzatore bizona',
                'Climatizzatore multizona',
                'Alzacristalli elettrici anteriori',
                'Alzacristalli elettrici posteriori',
                'Bracciolo',
                'Chiusura centralizzata',
                'Keyless Entry',
                'Keyless Start',
                'Servosterzo',
                'Cruise control',
                'Cruise control adattivo',
                'Limitatore di velocità',
                'Sensore pioggia',
                'Sensore luci',
                'Specchietti elettrici',
                'Specchietti riscaldabili',
                'Specchietti ripiegabili elettricamente',
                'Retrovisore autoanabbagliante',
                'Portellone elettrico',
                'Porte scorrevoli elettriche',
                'Freno di stazionamento elettrico',
                'Head-up display',
            ],

            'Interni e sedili' => [
                'Interni in pelle',
                'Interni in tessuto',
                'Interni in Alcantara',
                'Interni in misto pelle',
                'Sedili sportivi',
                'Sedili riscaldabili',
                'Sedili ventilati',
                'Sedili massaggianti',
                'Sedili regolabili elettricamente',
                'Sedili con memoria',
                'Supporto lombare',
                'Sedili posteriori ribaltabili',
                'Volante in pelle',
                'Volante multifunzione',
                'Volante riscaldabile',
                'Illuminazione ambientale',
                'Palette cambio al volante',
            ],

            'Sicurezza' => [
                'ABS',
                'ESP',
                'Controllo della trazione',
                'Airbag conducente',
                'Airbag passeggero',
                'Airbag laterali',
                'Airbag a tendina',
                'Airbag ginocchia',
                'ISOFIX',
                'Immobilizzatore elettronico',
                'Antifurto',
                'Monitoraggio pressione pneumatici',
                'Frenata automatica di emergenza',
                'Riconoscimento segnali stradali',
                'Avviso superamento corsia',
                'Mantenimento corsia',
                'Monitoraggio angolo cieco',
                'Rilevamento stanchezza',
                'Assistenza partenza in salita',
                'Assistenza discesa',
                'Chiamata di emergenza',
                'Rilevamento pedoni',
            ],

            'Parcheggio e assistenza alla guida' => [
                'Sensori parcheggio anteriori',
                'Sensori parcheggio posteriori',
                'Retrocamera',
                'Telecamera anteriore',
                'Telecamere 360°',
                'Parcheggio automatico',
                'Assistenza traffico trasversale',
                'Guida assistita',
            ],

            'Multimedia e tecnologia' => [
                'Autoradio',
                'Radio DAB',
                'Bluetooth',
                'Vivavoce',
                'Navigatore satellitare',
                'Apple CarPlay',
                'Android Auto',
                'Presa USB',
                'Presa AUX',
                'Touchscreen',
                'Computer di bordo',
                'Quadro strumenti digitale',
                'Impianto audio premium',
                'Ricarica wireless smartphone',
                'Hotspot Wi-Fi',
                'Comandi vocali',
            ],

            'Illuminazione' => [
                'Fari alogeni',
                'Fari Xenon',
                'Fari Bi-Xenon',
                'Fari LED',
                'Fari Matrix LED',
                'Fari laser',
                'Fari adattivi',
                'Fendinebbia',
                'Luci diurne LED',
                'Abbaglianti automatici',
                'Fanali posteriori LED',
                'Lavafari',
            ],

            'Esterni e carrozzeria' => [
                'Cerchi in lega',
                'Cerchi in acciaio',
                'Vernice metallizzata',
                'Vernice perlata',
                'Tetto apribile',
                'Tetto panoramico',
                'Vetri oscurati',
                'Barre portatutto',
                'Gancio traino',
                'Spoiler',
                'Pacchetto sportivo',
                'Parabrezza riscaldabile',
                'Capote elettrica',
            ],

            'Meccanica ed extra' => [
                'Start & Stop',
                'Assetto sportivo',
                'Sospensioni adattive',
                'Sospensioni pneumatiche',
                'Modalità di guida selezionabili',
                'Differenziale autobloccante',
                'Ruota di scorta',
                'Ruotino di scorta',
                'Kit riparazione pneumatici',
                'Pneumatici estivi',
                'Pneumatici invernali',
                'Pneumatici quattro stagioni',
                'Filtro antiparticolato',
            ],

            'Mobilità elettrica e ibrida' => [
                'Ricarica rapida DC',
                'Ricarica AC trifase',
                'Cavo di ricarica Tipo 2',
                'Cavo di ricarica domestica',
                'Pompa di calore',
                'Frenata rigenerativa',
                'Preclimatizzazione abitacolo',
                'Vehicle to Load (V2L)',
                'Programmazione della ricarica',
            ],

        ];

        foreach ($categories as $category => $options) {

            foreach ($options as $option) {

                Option::firstOrCreate(
                    ['name' => $option],
                    ['category' => $category]
                );
            }
        }
    }
}
