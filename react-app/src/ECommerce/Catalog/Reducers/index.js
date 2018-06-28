import {combineReducers} from 'redux';
import {setParameter} from '../../../lib/utils'

const initialState = {
    isFetching: false,
    didInvalidate: false,
    products: {},
    attributes: [],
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

        case "setVariant":
            return setParameter({...state}, 'product.variant', action.variant)


        case "receiveAttributes":
            return Object.assign({}, state, {
                attributes: action.attributes
            });

        case "featured":
            /*return {...state,
                featured: {
                    ...state.featured,
                    items: action.products
                }
            };*/
            let newState = {...state};
            newState.featured.items = action.products;
            return newState;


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