import {combineReducers} from 'redux';

const initialState = {
    isFetching: false,
    didInvalidate: false,
    products: {},
    featured: [],
    latest: [],
    productPaginator: {}
}

function catalogApp(state = initialState, action){
    switch (action.type) {
        case "featured":
            return Object.assign({}, state, {
                featured: action.products
            });

        case "latest":
            return Object.assign({}, state, {
                latest: action.products
            });

        case "paginatedProducts":
            return Object.assign({}, state, {
                productPaginator: action.paginatedProducts
            });

        case "receiveProduct":

            let products = Object.assign({}, state.products, {
                [action.product.id]: action.product
            });
            return Object.assign({}, state, {
                products: products
            });

        default:
            return state;
    }
}




export default catalogApp;