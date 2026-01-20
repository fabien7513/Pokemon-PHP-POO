<?php
class PokemonRepository extends Db
{
    public static function request($query, $params = null)
    {
        $query = self::connect()->prepare($query);
        $query->execute($params);
        self::disconnect();
        return $query;
    }

    public static function getPokemon()
    {
        return self::request("SELECT * FROM Pokemon")->fetchAll();
    }

    public static function getPokemonById($id)
    {
        return self::request("SELECT * FROM Pokemon WHERE id=:id", [":id" => $id])->fetchAll();
    }

    public static function deletePokemon($id)
    {
        return self::request("DELETE FROM Pokemon WHERE id=:id", [":id" => $id]);
    }

    public static function capturePokemon($id)
    {
        return self::request("UPDATE Pokemon SET isCaptured = 1 WHERE id=:id", [":id" => $id]);
    }

    public static function showCapturedPokemon(){
        return self::request("SELECT * FROM Pokemon WHERE isCaptured = 1") -> fetchALL();
    }


    public static function delivrerPokemon($id){
        return self::request("UPDATE Pokemon SET isCaptured = 0 WHERE id=:id", [":id" => $id]); 
    }









}
