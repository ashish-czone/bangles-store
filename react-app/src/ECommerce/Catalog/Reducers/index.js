import {combineReducers} from 'redux';

const initialState = {
    isFetching: false,
    didInvalidate: false,
    products: [

    ]
}

function catalogApp(state = initialState, action){
    switch (action.type) {
        case "listProducts":
            return Object.assign({}, state, {
                products: action.products
            });

        default:
            return state;
    }
}




export default catalogApp;