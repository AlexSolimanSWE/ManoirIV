const filterDuplicates = (hits: any[], query: any, recentSearches: { getRecentSearches: (arg0: any) => any; }) => {
    const lastQueriesForQuery = recentSearches.getRecentSearches(query);
    const uniqueObjectIDs = new Set(
      lastQueriesForQuery.map((search: { data: { objectID: any; }; }) => search.data.objectID)
    );
    // Set a new property called "__recentlySearched" so that
    // we can differ these results from the actual Algolia results
    const lastQueries = lastQueriesForQuery.map((result: { data: any; }) => ({
      ...result.data,
      __recentlySearched: true
    }));
  
    // Return the previously searched queries concatenated
    // with new Algolia results.
  
    return lastQueries
      .concat(hits.filter(hit => !uniqueObjectIDs.has(hit.objectID)))
      .slice(0, 20);
  };
  
  export default filterDuplicates;
  