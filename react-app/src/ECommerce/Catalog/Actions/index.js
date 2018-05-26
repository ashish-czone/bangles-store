export function addProduct(){
    return {
        type: "addProduct"
    };
}
export function listProducts(products){

    return {
        type: "listProducts",
        products: products
    };
}

export function fetchProducts() {

    return function (dispatch) {

        return fetch('http://172.16.0.166/~ashish/bangles-store/public/api/catalog/products')
            .then(
                response => {
                    return response.json();
                },
                error => console.warn('An error occurred.', error)
            )
            .then(json => dispatch(listProducts(json)))
    }
}