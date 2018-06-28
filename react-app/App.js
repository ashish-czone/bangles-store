import React, { Component } from 'react';
import SideBar from './src/SideBar/SideBar'
import { Font, AppLoading } from "expo";
import {createDrawerNavigator, DrawerItems} from "react-navigation"
import HomeScreen from './src/HomeScreen'
import ProductScreen from './src/ECommerce/Catalog/Components/ProductScreen'
import CatalogScreen from './src/ECommerce/Catalog/Components/CatalogScreen'

import {createStore, applyMiddleware} from 'redux';
import {Provider} from 'react-redux'
import allReducers from './src/ECommerce/Catalog/Reducers';
import thunkMiddleware from 'redux-thunk'
import {AppRegistry} from "react-native";
import MyApp from './src/App'

const store = createStore(
    allReducers,
    applyMiddleware(
        thunkMiddleware
    )
);

const Drawer = createDrawerNavigator(
    {
        Home: {
            screen: HomeScreen,
        },
        Product:{
            screen: ProductScreen
        },
        Catalog:{
            screen: CatalogScreen
        }
    },
    {
        contentComponent: SideBar,
        drawerWidth: 300
    }
);

const Env = {
    API_URL: 'http://172.16.0.55/czone_projects/e-store/bangles-store/public/index.php/'
}

export default class App extends Component {

    state = {
        loading:true
    }


    async componentWillMount() {
        await Font.loadAsync({
            Roboto: require("native-base/Fonts/Roboto.ttf"),
            Roboto_medium: require("native-base/Fonts/Roboto_medium.ttf"),
            Ionicons: require("native-base/Fonts/Ionicons.ttf")
        });
        this.setState({ loading: false });
    }

    render() {
        if(this.state.loading){
            return <AppLoading/>
        }else{
            return (
                <Provider store= {store}>
                    <Drawer/>
                </Provider>
            );
        }

    }
}

export {Env};

