import React, { Component } from 'react';
import { View,StyleSheet, ScrollView, Text, TouchableOpacity } from 'react-native';
export default class SlideMenu extends Component {
    render() {
        return (
            <ScrollView style={styles.container}>
                <Text style={styles.controlText}>Control Panel</Text>
                <TouchableOpacity style={styles.button}>
                    <Text>Close Drawer</Text>
                </TouchableOpacity>
            </ScrollView>
        );
    }
}

const styles = StyleSheet.create({
    container: {
        flex: 1,
        padding: 20,
        backgroundColor: '#ececec',
    },
    controlText: {
        color: 'white',
    },
    button: {
        backgroundColor: 'white',
        borderWidth: 1,
        borderColor: 'black',
        padding: 10,
    }
})