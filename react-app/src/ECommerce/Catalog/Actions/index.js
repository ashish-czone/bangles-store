import {Env} from '../../../../App'


export function addProduct(){
    return {
        type: "addProduct"
    };
}

export function onProductAttributeChanged(variants, attributes){
    let payload = {
        type: 'null'
    };
    _.each(variants, (variant) => {
        let matched = true;
        _.each(variant.attributeValuesRef, (attributeValueRef) => {
            console.warn(attributeValueRef);
            if(attributes[attributeValueRef.attributeValue.attribute_id] !== attributeValueRef.attribute_value_id){
                matched = false;
            }
        })
        if(matched){
            payload = {
                type: 'setVariant',
                variant: variant
            }
        }
    })
    return payload;
}


export function listProducts(products, type){

    return {
        type: type,
        products: products
    };
}

export function listPaginatedProducts(paginatedProducts){

    return {
        type: 'paginatedProducts',
        paginatedProducts: paginatedProducts
    };
}

export function receiveProduct(product){

    return {
        type: "receiveProduct",
        product: product
    };
}


export function fetchProducts(type = null) {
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

export function fetchPaginatedProducts() {
    let url = 'http://172.16.0.166/~ashish/bangles-store/public/api/catalog/products/index';

    return function (dispatch) {

        return fetch(url)
            .then(
                response => {
                    return response.json();
                },
                error => console.warn('An error occurred.', error)
            )
            .then(json => dispatch(listPaginatedProducts(json)))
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

export function fetchAttributes() {

    let url = Env.API_URL+'api/attributes/';

    return function (dispatch) {

        return fetch(url)
            .then(
                response => {
                    return response.json();
                },
                error => console.warn('An error occurred.', error)
            )
            .then(json => dispatch({
                type: "receiveAttributes",
                attributes: json
            }))
    }
}