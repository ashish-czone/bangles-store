import {combineReducers} from 'redux';

const initialState = {
    isFetching: false,
    didInvalidate: false,
    products: {},
    featured: {
        title: 'Featured',
        description: 'Best sale today',
        items:[
            /*{
                title: "Product Name",
                price: "50.00",
                image: {
                    file_thumbnails: {
                        small:"https://images-na.ssl-images-amazon.com/images/I/81q648i%2BXgL._SX522_.jpg"
                    }
                }
            }*/
        ]
    },
    latest: {
        title: 'Latest',
        description: 'Best sale today',
        items:[]
    },
    productPaginator: {}
}

function catalogApp(state = initialState, action){
    switch (action.type) {
        case "featured":
            return Object.assign({}, state, {
                featured: Object.assign({}, state.featured, {
                    items: action.products
                })
            });

        case "latest":
            return Object.assign({}, state, {
                latest: Object.assign({}, state.latest, {
                    items: action.products
                })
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