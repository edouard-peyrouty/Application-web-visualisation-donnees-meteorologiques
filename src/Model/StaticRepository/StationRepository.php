<?php
    namespace App\Model\StaticRepository;

    use App\Model\DataObject\Station;

    class StationRepository extends AbstractRepository {

        protected function getNomTable() : string {
            return "Station";
        }

        protected function getNomClePrimaire(): string {
            return "numer_sta";   
        }

        protected function getNomsColonnes(): array {
            return ["numer_sta", "nom", "code_reg", "code_dep", "longitude", "latitude"];
        }

        public function construire(array $objetFormatTableau): Station {
            $objetFormatTableau["code_reg"] ?? $objetFormatTableau["code_reg"] = 0;
            $objetFormatTableau["code_dep"] ?? $objetFormatTableau["code_dep"] = 0;
            return new Station(
                            $objetFormatTableau["numer_sta"],
                            $objetFormatTableau["nom"],
                            $objetFormatTableau["code_reg"],
                            $objetFormatTableau["code_dep"],
                            $objetFormatTableau["longitude"],
                            $objetFormatTableau["latitude"]
                        );
        } 

        /*public static function getStation($id): Station {

            return new Station(

            );
        }*/
    }
?>