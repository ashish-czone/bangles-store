export function addProduct(){
    return {
        type: "addProduct"
    };
}


export function listProducts(products, type){

    return {
        type: type,
        products: products
    };
}

export function receiveProduct(product){

    return {
        type: "receiveProduct",
        product: product
    };
}

export function fetchProducts(type) {
    let url;
    if(type === 'latest'){
        url = 'http://172.16.0.166/~ashish/bangles-store/public/api/catalog/products/latest';
    }else if(type === 'featured'){
        url = 'http://172.16.0.166/~ashish/bangles-store/public/api/catalog/products/featured';
    }

    return function (dispatch) {

        return fetch(url)
            .then(
                response => {
                    return response.json();
                },
                error => console.warn('An error occurred.', error)
            )
            .then(json => dispatch(listProducts(json, type)))
    }
}

export function fetchProductDetail(id) {

    let url = 'http://172.16.0.166/~ashish/bangles-store/public/api/catalog/products/'+id;

    return function (dispatch) {

        return fetch(url)
            .then(
                response => {
                    return response.json();
                },
                error => console.warn('An error occurred.', error)
            )
            .then(json => dispatch(receiveProduct(json)))
    }
}