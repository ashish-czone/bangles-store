<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 06/12/17
 * Time: 7:10 PM
 */

namespace Czone\Core\Api\Traits;


use Czone\Core\Api\Classes\PorterStemmer;
use Illuminate\Database\Eloquent\Builder;

trait UsesFullTextSearch
{



    /**
     * @param Builder $builder
     * @param string $keyword
     * @param array|string $searchColumns- This may be an array of columns, but there must be a FULLTEXT index created on those
     * columns. So, if we are going to use ['title', 'description'], then there must be a FULLTEXT index on (title, description)
     * @param string $usePartialMatching LAST_WORD|ALL_WORDS|NONE
     * @param bool $useStemming
     * @param string $mode BOOLEAN|NATURAL
     *
     *
     *
      $query
            ->selectMatch('listings.title', $request['filters']['keyword'], 'ALL_WORDS')
            ->selectMatch(['listings.origin', 'listings.destination'], $request['filters']['keyword'], 'ALL_WORDS')
            ->where(function ($query) use ($request){
            $query->whereMatch('listings.title', $request['filters']['keyword'], 'ALL_WORDS')
            ->orWhereMatch(['listings.origin', 'listings.destination'], $request['filters']['keyword'], 'ALL_WORDS')
            ;
            })

     * ->orderByRelevance(2, 1)
    //OrderByrelevance will assign weights to the searchColumns
     * so, if we called 'selectMatch' twice, and then orderByRelevance(2,1), it will assign weight 2 to the
     * columns in first 'selectMatch' call, and 1 to the second call

     *
     */
    public function scopeWhereMatch(Builder $builder, $searchColumns, string $keyword, $usePartialMatching = 'NONE', $useStemming = false, $mode = 'BOOLEAN', $glue = 'AND'){
        list($modeSql, $searchColumns) = $this->getParameters($mode, $searchColumns);
        $keyword = $this->modifyKeyword($keyword, $usePartialMatching, $useStemming);

        $builder
            ->whereRaw("MATCH($searchColumns) AGAINST (? $modeSql)", [$keyword], $glue);
        return $builder;
    }

    public function scopeOrWhereMatch(Builder $builder, $searchColumns, string $keyword, $usePartialMatching = 'NONE', $useStemming = false, $mode = 'BOOLEAN'){
        return $this->scopeWhereMatch($builder, $searchColumns, $keyword, $usePartialMatching, $useStemming, $mode, 'OR');
    }

    public function scopeSelectMatch(Builder $builder, $searchColumns, string $keyword, $usePartialMatching = 'NONE', $useStemming = false, $mode = 'BOOLEAN'){
        list($modeSql, $searchColumns) = $this->getParameters($mode, $searchColumns);
        $keyword = $this->modifyKeyword($keyword, $usePartialMatching, $useStemming);
        $builder->rank_alias = !isset($builder->rank_alias)? 1: $builder->rank_alias+1;

        $builder
            ->selectRaw("MATCH($searchColumns) AGAINST (? $modeSql) as rank{$builder->rank_alias}", [$keyword])
            ;
        return $builder;
    }

    private function getParameters($mode, $searchColumns){
        $modeSql = $mode == 'BOOLEAN'? 'IN BOOLEAN MODE':'';
        $searchColumns = is_array($searchColumns)? implode(',', $searchColumns): $searchColumns;
        return [$modeSql, $searchColumns];
    }

    private function modifyKeyword($keyword, $usePartialMatching, $useStemming){
        $keywords = explode(' ', $keyword);
        if($useStemming){
            foreach ($keywords as $k => $keyword){
                $keywords[$k] = PorterStemmer::stem(trim($keyword));
            }
        }
        if($usePartialMatching == 'ALL_WORDS'){
            foreach ($keywords as $k => $keyword){
                if(trim($keyword) !== ''){
                    $keywords[$k] = trim($keyword).'*';
                }
            }
        }elseif($usePartialMatching == 'LAST_WORD'){
            if(trim($keywords[count($keywords)-1]) !== ''){

                $keywords[count($keywords)-1] = trim($keywords[count($keywords)-1]).'*';
            }
        }
        $keyword = implode(' ', $keywords);
        return $keyword;
    }

    public function scopeOrderByRelevance(Builder $builder, ...$weights){
        $orderByClause = [];
        for ($i = 1; $i <= $builder->rank_alias; $i++){
            $orderByClause[] = (is_array($weights) && isset($weights[$i]))? "rank{$i}*".$weights[$i-1]: "rank{$i}";
        }

        return $builder->orderBy(\DB::raw(implode('+', $orderByClause)), 'DESC');
    }
}