import React, { Component } from 'react';
import { Container, Content, Text, Card, Body, Button, Title, CardItem, H2, Left, Icon, Right, Footer, FooterTab, Badge } from 'native-base';
import { fetchProductDetail } from '../Actions/index.js';
import {bindActionCreators} from 'redux';
import {connect} from 'react-redux';
import {Image, ScrollView, StyleSheet, View} from 'react-native'
import PropTypes from 'prop-types'
import Header from './../../../resources/components/Header'
import Carousel from 'react-native-snap-carousel';


const styles = StyleSheet.create({
    wrapper: {
        height: 300
    },
    slide: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center'
    },
})


class ProductScreen extends Component{

    componentDidMount(){
        this.props.fetchProductDetail(this.props.navigation.getParam('id'));
    }

    render(){
        let images = [];
        _.each(this.props.product.images, (image) => {
            images.push({
                source: {uri: image.file_thumbnails.THUMB_IMAGE_GALLERY_BIG}
            })
        });

        return(
            <Container>
                <Header navigation={this.props.navigation} title="Product Screen"/>
                <ScrollView>
                    <H2>{this.props.product.title}</H2>
                    {this.props.product.images &&
                    <Carousel
                        ref={(c) => { this._carousel = c; }}
                        data={this.props.product.images}
                        renderItem={({item, index}) => {
                            return (
                                <View style={styles.slide}>
                                    <Image source={{uri:item.file_thumbnails.small}} style={{width: 300, height: 300}}/>
                                    <Text style={styles.title}>{ item.file_thumbnails.small }</Text>
                                </View>
                            );
                        }}
                        sliderWidth={300}
                        itemWidth={280}
                    />
                    }

                </ScrollView>

            </Container>

        );
    }
}


function mapStateToProps(state, props){
    let id = props.navigation.getParam('id');
    let product = _.find(state.products,  (product) => {
        return parseInt(product.id) === parseInt(id);
    });
    return{
        product : product || {}
    };
}

function matchDispatchToProps(dispatch, props){
    return bindActionCreators({fetchProductDetail: fetchProductDetail}, dispatch)
}

export default connect(mapStateToProps, matchDispatchToProps)(ProductScreen);
