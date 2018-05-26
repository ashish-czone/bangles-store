import React, { Component } from 'react';
import SideBar from './src/SideBar/SideBar'
import { Font, AppLoading } from "expo";
import {createDrawerNavigator, DrawerItems} from "react-navigation"
import HomeScreen from './src/HomeScreen'
import ProductScreen from './src/ProductScreen'
import { AppRegistry, Image, StatusBar, ScrollView, SafeAreaView } from "react-native";


const Drawer = createDrawerNavigator(
    {
        Home: {
            screen: HomeScreen,
        },
        Product:{
            screen: ProductScreen
        }
    },
    {
        contentComponent: SideBar,
        drawerWidth: 300
    }
);

export default class App extends Component {

    state = {
        loading:true
    }


    async componentWillMount() {
        console.warn('APP getting called');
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
                <Drawer/>
            );
        }

    }
}

