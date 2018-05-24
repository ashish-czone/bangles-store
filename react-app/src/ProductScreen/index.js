import React, { Component } from "react";
import ProductScreen from "./ProductScreen.js";
import SideBar from "../SideBar/SideBar.js";
import { DrawerNavigator } from "react-navigation";
const ProductScreenRouter = DrawerNavigator(
    {
        Home: { screen: HomeScreen },
        Chat: { screen: MainScreenNavigator },
        Profile: { screen: Profile }
    },
    {
        contentComponent: props => <SideBar {...props} />
    }
);
export default ProductScreenRouter;
