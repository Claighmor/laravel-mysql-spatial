<?php

namespace Fleetbase\LaravelMysqlSpatial\Eloquent;

use Illuminate\Database\Query\Grammars\PostgresGrammar;
use Illuminate\Database\Query\Expression;

class SpatialExpression extends Expression
{
    #[\ReturnTypeWillChange]
    public function getValue($grammar)
    {
        // PostGIS's ST_GeomFromText takes (wkt, srid) — no MySQL 'axis-order' arg.
        // WKT is already emitted long-lat (POINT(lng lat)), which PostGIS expects.
        if ($grammar instanceof PostgresGrammar) {
            return 'ST_GeomFromText(?, ?)';
        }

        return "ST_GeomFromText(?, ?, 'axis-order=long-lat')";
    }

    public function getSpatialValue()
    {
        return $this->value->toWkt();
    }

    public function getSrid()
    {
        // Fleetbase geometry is WGS84; treat an unset SRID (0) as 4326 so it
        // matches the geometry(<Type>,4326) columns (PostGIS rejects SRID 0 there).
        return $this->value->getSrid() ?: 4326;
    }
}
