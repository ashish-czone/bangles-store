import React from "react";
import { AppRegistry, Image, StatusBar, ScrollView, SafeAreaView, View } from "react-native";
import { Container, Content, Text, List, ListItem } from "native-base";
import {DrawerItems} from 'react-navigation'
const routes = ["Home", "Chat", "Profile"];

export default class SideBar extends React.Component {

    constructor(props){
        super(props);
        this.props = props;
        console.error('This is not getting called');
    }

    render() {
        return (
             <View>
                 <Text>Teshufisuhf</Text>
                    <Image
                        source={{
                            uri: "https://github.com/GeekyAnts/NativeBase-KitchenSink/raw/react-navigation/img/drawer-cover.png"
                        }}
                        style={{
                            height: 120,
                            alignSelf: "stretch",
                            justifyContent: "center",
                            alignItems: "center"
                        }}>
                        <Image
                            square
                            style={{ height: 80, width: 70 }}
                            source={{
                                uri: "https://github.com/GeekyAnts/NativeBase-KitchenSink/raw/react-navigation/img/logo.png"
                            }}
                        />
                    </Image>
                    <ScrollView alwaysBounceVertical={false}>
                        <SafeAreaView forceInset={{ top: 'always', horizontal: 'never' }}>
                            <DrawerItems {...this.props.navigation.routes} />
                        </SafeAreaView>
                    </ScrollView>
                </View>
        );
    }
}