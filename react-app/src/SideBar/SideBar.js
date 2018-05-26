import React from "react";
import { AppRegistry, Image, StatusBar, ScrollView, SafeAreaView, View } from "react-native";
import { Container, Content, Text, List, ListItem } from "native-base";
import {DrawerItems} from 'react-navigation'

export default class SideBar extends React.Component {


    render() {
        return (
             <View>
                 <Text>Teshufisuhf</Text>
                    <Image
                        source={{
                            uri: "https://s.w.org/style/images/about/WordPress-logotype-wmark.png"
                        }}
                        style={{
                            width:100,
                            height:100,
                            justifyContent: "center",
                            alignItems: "center"
                        }}>

                    </Image>

                    <ScrollView alwaysBounceVertical={false}>
                        <SafeAreaView forceInset={{ top: 'always', horizontal: 'never' }}>
                            <DrawerItems {...this.props} />
                        </SafeAreaView>
                    </ScrollView>
                </View>
        );
    }
}