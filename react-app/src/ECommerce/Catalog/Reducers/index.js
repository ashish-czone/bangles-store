import {combineReducers} from 'redux';

const initialState = {
    isFetching: false,
    didInvalidate: false,
    products: [],
    featured: [],
    latest: []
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


        default:
            return state;
    }
}




export default catalogApp;