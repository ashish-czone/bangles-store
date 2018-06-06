'use strict'
import React, { Component } from 'react'
import {
    View, StyleSheet
} from 'react-native'

export default class Grid extends Component {
    constructor(props) {
        super(props)
    }

    render() {
        return (
            <View style={[ styles.grid, this.props.style || {} ]}>{ this.props.children }</View>
        )
    }
}

const styles = StyleSheet.create({
    grid: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        flexWrap: 'wrap',
        paddingRight: 15,
        paddingLeft: 15,
        marginBottom: -20
    }
})

